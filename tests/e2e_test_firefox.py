"""
E2E 測試腳本 - 使用 Playwright (Firefox 版本)
登入功能測試
"""

import asyncio
from playwright.async_api import async_playwright


async def test_login_success():
    """測試成功登入"""
    async with async_playwright() as p:
        browser = await p.firefox.launch()
        page = await browser.new_page()
        
        # 訪問登入頁面
        await page.goto("http://localhost/project/login.php")
        
        # 填入用戶名
        await page.fill('input[name="username"]', 'testuser')
        
        # 填入密碼
        await page.fill('input[name="password"]', 'testpass')
        
        # 點擊登入按鈕
        await page.click('button.btn')
        
        # 等待重定向到 index.php
        await page.wait_for_url("**/index.php*")
        
        # 驗證頁面內容
        content = await page.content()
        assert 'index.php' in page.url or 'project' in page.url
        
        print("✓ 登入成功測試通過")
        
        await browser.close()


async def test_login_fail():
    """測試登入失敗"""
    async with async_playwright() as p:
        browser = await p.firefox.launch()
        page = await browser.new_page()
        
        # 訪問登入頁面
        await page.goto("http://localhost/project/login.php")
        
        # 填入錯誤的用戶名
        await page.fill('input[name="username"]', 'wronguser')
        
        # 填入錯誤的密碼
        await page.fill('input[name="password"]', 'wrongpass')
        
        # 點擊登入按鈕
        await page.click('button.btn')
        
        # 等待錯誤訊息
        await page.wait_for_selector('text=登入失敗', timeout=5000)
        
        # 驗證錯誤訊息出現
        error_text = await page.text_content('text=登入失敗')
        assert error_text is not None
        
        print("✓ 登入失敗測試通過")
        
        await browser.close()


async def main():
    """運行所有測試"""
    print("開始 E2E 測試 (Firefox)...\n")
    
    try:
        await test_login_success()
    except Exception as e:
        print(f"✗ 登入成功測試失敗: {e}")
    
    try:
        await test_login_fail()
    except Exception as e:
        print(f"✗ 登入失敗測試失敗: {e}")
    
    print("\n測試完成")


if __name__ == "__main__":
    asyncio.run(main())
