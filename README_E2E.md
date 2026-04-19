# E2E 測試腳本

這個項目包含了使用 Codeception 進行的 E2E 測試腳本。

## 設置

1. 安裝 PHP 和 Composer（已安裝）。

2. 安裝依賴：
   ```
   php composer.phar install
   ```

3. 安裝 ChromeDriver：
   - 下載與您的 Chrome 版本匹配的 ChromeDriver。
   - 將 chromedriver.exe 放在系統 PATH 中，或項目目錄中。

4. 啟動本地服務器：
   - 確保您的 PHP 應用運行在 http://localhost/project

## 運行測試

運行所有測試：
```
php vendor/codeception/codeception/codecept run
```

運行特定測試：
```
php vendor/codeception/codeception/codecept run Acceptance
```

## 測試內容

- `LoginCest.php`: 測試登入功能，包括成功登入和失敗登入。

## 配置

- `codeception.yml`: 測試配置。
- URL 設置為 `http://localhost/project`，請根據需要調整。