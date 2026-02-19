<?php

declare(strict_types=1);

use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;
use PHPUnit\Framework\TestCase;

final class FullFlowTest extends TestCase
{
    private string $baseUrl;
    private string $selenoidUrl;
    private RemoteWebDriver $driver;
    private string $username;
    private string $password = 'e2e_test_password_123';
    private string $postTitle = '';
    private string $postContent = 'E2E test post content ';

    protected function setUp(): void
    {
        parent::setUp();
        $this->baseUrl = rtrim(getenv('BASE_URL') ?: 'http://localhost:8080', '/');
        $this->selenoidUrl = rtrim(getenv('SELENOID_URL') ?: 'http://localhost:4444/wd/hub', '/');
        $this->username = 'e2e_' . time();
        $this->postContent .= time();
    }

    protected function tearDown(): void
    {
        if (isset($this->driver)) {
            $this->driver->quit();
        }
        parent::tearDown();
    }

    public function testFullFlowRegisterLoginCreatePostSearchAndViewPost(): void
    {
        $this->driver = RemoteWebDriver::create(
            $this->selenoidUrl,
            DesiredCapabilities::chrome(),
            60000,
            60000
        );
        $this->driver->manage()->timeouts()->implicitlyWait(5);
        $this->driver->manage()->window()->maximize();

        $this->register();
        $this->login();
        $this->createPost();
        $this->searchAndViewPost();
    }

    private function register(): void
    {
        $this->driver->get($this->baseUrl . '/register.php');
        $this->driver->findElement(WebDriverBy::id('username'))->sendKeys($this->username);
        $this->driver->findElement(WebDriverBy::id('password'))->sendKeys($this->password);
        $this->driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::urlContains('login.php'),
            'After registration should redirect to login.php'
        );
    }

    private function login(): void
    {
        $this->driver->findElement(WebDriverBy::id('username'))->sendKeys($this->username);
        $this->driver->findElement(WebDriverBy::id('password'))->sendKeys($this->password);
        $this->driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::urlContains('index.php'),
            'After login should redirect to index.php'
        );
    }

    private function createPost(): void
    {
        $this->postTitle = 'E2E post ' . time();
        $this->driver->get($this->baseUrl . '/create_post.php');
        $this->driver->findElement(WebDriverBy::id('title'))->sendKeys($this->postTitle);
        $this->driver->findElement(WebDriverBy::id('content'))->sendKeys($this->postContent);
        $this->driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();
        $this->driver->wait(10)->until(
            WebDriverExpectedCondition::urlContains('post.php?id='),
            'After create post should redirect to post view'
        );
    }

    private function searchAndViewPost(): void
    {
        $this->driver->get($this->baseUrl . '/search.php');
        $searchInput = $this->driver->findElement(WebDriverBy::id('search'));
        $searchInput->clear();
        $searchInput->sendKeys('E2E post');
        $this->driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();

        $link = $this->driver->findElement(WebDriverBy::linkText($this->postTitle));
        $this->assertTrue($link->isDisplayed(), 'Search results should contain the created post link');
        $link->click();

        $body = $this->driver->findElement(WebDriverBy::tagName('body'))->getText();
        $this->assertStringContainsString($this->postTitle, $body, 'Post page should show the title');
        $this->assertStringContainsString($this->postContent, $body, 'Post page should show the content');
    }
}
