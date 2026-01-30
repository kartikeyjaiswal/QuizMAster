package com.frugaltesting;

import io.github.bonigarcia.wdm.WebDriverManager;
import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.openqa.selenium.By;
import org.openqa.selenium.JavascriptExecutor;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.Select;
import org.openqa.selenium.support.ui.WebDriverWait;

import java.io.File;
import java.time.Duration;
import java.util.List;

import static org.junit.jupiter.api.Assertions.assertTrue;
import static org.junit.jupiter.api.Assertions.assertEquals;

public class QuizAutomationTest {

    private WebDriver driver;
    private WebDriverWait wait;
    private String baseUrl;

    @BeforeEach
    public void setUp() {
        WebDriverManager.chromedriver().setup();
        driver = new ChromeDriver();
        driver.manage().window().maximize();
        wait = new WebDriverWait(driver, Duration.ofSeconds(10));

        // Point to the running local PHP Server
        // REQUIRED: Run 'php -S localhost:8000' in the project root before testing
        baseUrl = "http://localhost:8000";
        // File file = new File("../index.php");
        // baseUrl = "file:///" + file.getAbsolutePath().replace("\\", "/"); // WONT
        // WORK for PHP
    }

    // Helper for Screenshots
    private void takeScreenshot(String name) {
        try {
            File scrFile = ((org.openqa.selenium.TakesScreenshot) driver)
                    .getScreenshotAs(org.openqa.selenium.OutputType.FILE);
            // Save to current folder or specific 'screenshots' folder
            File destFile = new File("screenshots/" + name + ".png");
            destFile.getParentFile().mkdirs();
            org.openqa.selenium.io.FileHandler.copy(scrFile, destFile);
            System.out.println("Screenshot saved: " + destFile.getAbsolutePath());
        } catch (Exception e) {
            System.out.println("Failed to take screenshot: " + e.getMessage());
        }
    }

    @Test
    public void testQuizFlow() throws InterruptedException {
        // 1. Verify Landing Page
        System.out.println("Navigating to: " + baseUrl);
        driver.get(baseUrl);
        takeScreenshot("1_LandingPage");

        String title = driver.getTitle();
        System.out.println("Page Title: " + title);
        assertTrue(title.contains("QuizMaster"), "Title should contain QuizMaster");

        // Select Category & Difficulty (Optional, but robust)
        Select catSelect = new Select(driver.findElement(By.id("category-select")));
        catSelect.selectByValue("any"); // Default

        Select diffSelect = new Select(driver.findElement(By.id("difficulty-select")));
        diffSelect.selectByValue("Easy"); // Let's try Easy

        // 2. Start Quiz
        System.out.println("Starting Quiz...");
        WebElement startBtn = driver.findElement(By.id("start-btn"));
        startBtn.click();
        takeScreenshot("2_QuizStart");

        // Verify First Question Displayed
        wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("quiz-page")));
        WebElement questionText = driver.findElement(By.id("question-text"));
        assertTrue(questionText.isDisplayed(), "Question text should be visible");
        System.out.println("First Question: " + questionText.getText());

        // 3. Question Navigation & Answer Selection
        // We will loop until we reach the results page
        boolean isQuizActive = true;
        int questionCount = 0;

        while (isQuizActive) {
            questionCount++;
            System.out.println("Answering Question #" + questionCount);

            // Wait for options
            List<WebElement> options = wait
                    .until(ExpectedConditions.presenceOfAllElementsLocatedBy(By.className("option-btn")));

            if (options.size() > 0) {
                // Determine which option to pick (Requirement: "Select the answer")
                // We'll pick the first one roughly
                options.get(0).click();
                System.out.println("Selected Option: " + options.get(0).getText());

                // Screenshot for just the first question to avoid clutter, or all?
                if (questionCount == 1)
                    takeScreenshot("3_Question_1_Answered");

                // Click Next
                WebElement nextBtn = driver.findElement(By.id("next-btn"));
                wait.until(ExpectedConditions.elementToBeClickable(nextBtn));
                nextBtn.click();

                // Check if result page is visible
                try {
                    Thread.sleep(500);
                    WebElement resultPage = driver.findElement(By.id("result-page"));
                    if (resultPage.isDisplayed() && !resultPage.getAttribute("class").contains("hidden")) {
                        isQuizActive = false;
                        System.out.println("Quiz Completed!");
                    }
                } catch (Exception e) {
                }
            } else {
                break;
            }

            if (questionCount > 15)
                break; // Safety break
        }

        // 5. Score Calculation / Result Analysis
        System.out.println("Verifying Results...");
        wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("result-page")));
        takeScreenshot("4_ResultAnalysis");

        WebElement resultHeader = driver.findElement(By.tagName("h2"));
        assertEquals("Quiz Completed!", resultHeader.getText());

        WebElement scoreText = driver.findElement(By.id("score-text"));
        System.out.println("Final Score: " + scoreText.getText());

        WebElement scorePercentage = driver.findElement(By.id("score-percentage"));
        System.out.println("Percentage: " + scorePercentage.getText());

        assertTrue(scoreText.isDisplayed());
    }

    @AfterEach
    public void tearDown() {
        if (driver != null) {
            driver.quit();
        }
    }
}
