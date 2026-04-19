<?php

class LoginCest
{
    public function _before(AcceptanceTester $I)
    {
        // 測試前的設置
    }

    // 測試登入功能
    public function testLogin(AcceptanceTester $I)
    {
        $I->amOnPage('/login.php'); // 訪問登入頁面
        $I->fillField('username', 'testuser'); // 填入用戶名
        $I->fillField('password', 'testpass'); // 填入密碼
        $I->click('登入'); // 點擊登入按鈕
        $I->seeInCurrentUrl('index.php'); // 檢查是否重定向到 index.php
        $I->see('歡迎'); // 檢查頁面是否有歡迎訊息或其他內容
    }

    // 測試登入失敗
    public function testLoginFail(AcceptanceTester $I)
    {
        $I->amOnPage('/login.php');
        $I->fillField('username', 'wronguser');
        $I->fillField('password', 'wrongpass');
        $I->click('登入');
        $I->see('登入失敗'); // 檢查錯誤訊息
    }
}