# XOOPS 模組修補追蹤（封存紀錄）

### 2026-12-09｜修正 MC-016（last_modified 不會更新）

- 新發現：無
- 已修正：MC-016。變更檔案：`admin/index.php`、`README`
- 已驗證：PHP 8.3／8.4／8.5 lint 通過；本機實測一般編輯會更新時間、勾選「勿自動更新」保留原值、另存新增有時間
- 重新開啟：無
- 未執行的驗證與原因：未回填既有 NULL 的 last_modified（屬資料改寫，未獲要求）；未改 SQL 欄位定義（程式寫入已涵蓋，不需 ALTER）
- 測試資料：本機 tinyd0 另增 1 筆（id=4「Third (save as)」）
- 建議接手順序：人工確認預覽彈窗 → 放上內容區塊驗證 MC-004 → 開除錯模式確認 MC-006 → 決定 MC-011～MC-013

### 2026-12-09｜修正 MC-014、MC-015（無障礙）

- 新發現：無（MC-015 範圍內另發現區塊設定按鈕 JS 指向舊欄位 `btitle` 而無作用，一併修正並記入 MC-015）
- 已修正：MC-014、MC-015。變更檔案：`language/tchinese_utf8/main.php`、`language/english/main.php`、`templates/tinycontent_index.tpl` 與 0～9、`templates/tinycontent_print.tpl` 與 0～9、`templates/admin/tinycontent_admin_index.tpl`、`templates/admin/tinycontent_admin_form.tpl`、`include/display.inc.php`、`include/print.inc.php`、`admin/header.php`、`blocks/tinycontent_content.php`、`css/tinyd.css`（新增）、`README`
- 已驗證：PHP 8.3／8.4／8.5 lint 通過；本機更新模組後實測（XOOPS 2.7.4／PHP 8.3）：前台導覽 aria-label、按鈕色 #0a3d91、次要字 #4d4d4d、按鈕高 44px、tinyd.css 帶版本參數載入；列印頁無自動列印、列印按鈕與連結色正確；後台 caption、th scope、編輯／刪除 aria-label、徽章與刪除連結對比；區塊設定兩按鈕鍵盤操作成功；各頁無 Warning/Notice
- 重新開啟：無
- 未執行的驗證與原因：螢幕報讀器實際朗讀、200% 縮放與 320px 重排未測；前台對比以白底計算，佈景若改背景色需另確認；測試時暫把 tc_display_pagenav 設為 1，已改回 0
- 測試資料：本機 tinyd0 另增 1 筆（id=3「Second page」）
- 建議接手順序：人工確認預覽彈窗 → 放上內容區塊驗證 MC-004 → 開除錯模式確認 MC-006 → 決定 MC-011～MC-013、MC-016

### 2026-12-09｜全模組首次稽核（資安、XOOPS 2.7.4、PHP 8.3～8.5、Smarty、Bootstrap 5、無障礙、MySQL 靜態）

- 新發現：MC-001～MC-016
- 使用者決定：本機安裝 tinyd0 實測；README 開 4.01（尚未釋出）並同步 `xoops_version.php` 版本 4.0.1-Stable／4.01；MC-009 移除 eval／Wiki；MC-010 停用 rewrite.php
- 已修正：MC-001～MC-010。另改 `include/render_function.inc.php`、`rewrite.php`、`README`。變更檔案：`admin/index.php`、`include/functions.inc.php`（新增）、`blocks/tinycontent_content.php`、`blocks/tinycontent_navigation.php`、`include/display.inc.php`、`include/print.inc.php`、`include/render_function.inc.php`、`include/search.inc.php`、`preview.php`、`xoops_version.php`、`templates/admin/tinycontent_admin_index.tpl`、`templates/tinycontent_print.tpl` 與 `tinycontent0～9_print.tpl`
- 已驗證：PHP 8.3.36／8.4.27／8.5.12 全模組 `php -l` 通過；CLI 測試 `tinyd_sanitize_nohtml()`、`tinyd_db_exec()`（有 exec／僅 queryF 兩種）結果正確；`TinyDTextSanitizer` 在 8.3、8.5 搭配 2.7.4 核心 `MyTextSanitizer` 可載入（簽章相容）；0～9 樣板與主樣板一致；Smarty 4/5 規則掃描（xoops-smarty-template-fix 規則）0 項；MySQL 僅靜態檢查：查詢皆以 `ORDER BY blockid` 搭配既有 `KEY(blockid)`，搜尋 `LIKE '%…%'` 必為全表掃描但資料量小，不建議新增索引
- 重新開啟：無
- 已驗證（實測，XOOPS 2.7.4／PHP 8.3.36／Smarty 4.5.8）：本機安裝 tinyd0（模組 ID 28）成功；MC-001、MC-002、MC-005、MC-007、MC-008、MC-010 實測通過；以 GET 觸發 deleteit 被 Ticket 擋下；站內搜尋可找到內容
- 未執行的驗證與原因：moveto 需第二個 TinyD 模組；內容區塊未放到頁面；未開除錯模式確認 deprecated 記錄；PHP 8.4／8.5 僅 lint 與 CLI 測試（網站跑 8.3）；`local.json` 未設定 `mysql.database`，未連線資料庫、未執行 EXPLAIN；預覽彈出視窗未出現：既有行為是在頁面載入時呼叫 `window.open`（非使用者點擊），一般瀏覽器也可能攔截；preview.php 內容本身正常，需人工確認
- 測試資料：本機 tinyd0 保留 1 筆測試內容（id=1「Edited title」）
- 建議接手順序：人工確認預覽彈窗 → 放上內容區塊驗證 MC-004 → 開除錯模式確認 MC-006 → MC-014、MC-015 無障礙修正 → 決定 MC-011～MC-013
