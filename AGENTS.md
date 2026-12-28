# tinyd0 (TinyD) 開發指引

## 模組概述

- 用途：XOOPS 靜態／自訂網頁內容模組（TinyD / TinyContent 可複製目錄版），提供前後台文章與外部檔案包裝顯示、列印、預覽、全站搜尋、導覽與內容區塊，以及 `mod_rewrite` 網址支援；後台編輯器使用 `tadtools` 的 `CkEditor`。
- 重要入口與目錄：
  - `xoops_version.php`：模組定義、動態子選單、區塊、設定與 `onupdate.inc.php` 更新掛鉤
  - 前台入口：`index.php`（主要內容頁）、`print.php`（友善列印）、`preview.php`（預覽）、`rewrite.php`（`mod_rewrite` 轉導）、`singlecontent.php`（單篇內容）
  - 後台入口：`admin/index.php`（新增／編輯／刪除內容與檔案包裝）、`admin/menu.php`、`admin/header.php`
  - `class/tinyd.textsanitizer.php`：`TinyDTextSanitizer`（繼承 `MyTextSanitizer`，處理 `[summary]`、`[pagebreak]`、`[siteimg]` 等標籤）
  - `include/`：核心顯示與共用函式（`display.inc.php`、`print.inc.php`、`render_function.inc.php`、`constants.inc.php`、`search.inc.php`、`functions.inc.php`、`onupdate.inc.php`、`updateblock.inc.php`）
  - `blocks/`：導覽區塊（`tinycontent_navigation.php`）與內容區塊（`tinycontent_content.php`）
  - `templates/` 與 `templates/blocks/`：Smarty 樣板（`tinycontent*_index.tpl`、`tinycontent*_print.tpl`、`tinycontent*_nav_block.tpl`）與同步腳本 `templates/mk_templates.sh`
  - `sql/`：各複製編號對應的建表 SQL（`tinycontent.sql`、`tinycontent0.sql`～`tinycontent9.sql`）
  - `content/`（包裝外部檔案目錄）、`rewrite/`、`language/tchinese_utf8/`、`language/english/`、`README`、`CHANGELOG`

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組設定、區塊、資料表或更新掛鉤 | `xoops_version.php`、`include/onupdate.inc.php`、`sql/tinycontent0.sql` |
| 前台顯示、列印、預覽或內容渲染 | `index.php`、`include/display.inc.php`、`include/render_function.inc.php`、`class/tinyd.textsanitizer.php` |
| 後台內容管理、表單與編輯器 | `admin/index.php`、`admin/menu.php`、`include/functions.inc.php` |
| 區塊與全站搜尋 | `blocks/tinycontent_navigation.php`、`blocks/tinycontent_content.php`、`include/search.inc.php` |
| 語系與更新記錄 | `language/tchinese_utf8/modinfo.php`、`README` |

## 編碼慣例

- **可複製目錄（Duplicatable）設計**：此模組以 `$mydirname = basename(dirname(__FILE__))` 擷取尾碼數字 `$mydirnumber`（本目錄 `tinyd0` 為 `0`），動態對應資料表（`tinycontent{$mydirnumber}`）、樣板（`tinycontent{$mydirnumber}_*.tpl`）、函式名（`tinycontent{$mydirnumber}_search`、`tinycontent{$mydirnumber}_block_nav`）與圖示。勿將目錄名或編號寫死為 `tinyd0` 或 `0`。
- **多編號樣板與 SQL 同步**：修改主樣板（`templates/tinycontent_index.tpl`、`templates/tinycontent_print.tpl`、`templates/blocks/tinycontent_nav_block.tpl`）或資料表結構時，需同步對應的 `0`～`9` 檔案（樣板可參考 `templates/mk_templates.sh`，SQL 需同步 `sql/tinycontent.sql` 與 `sql/tinycontent0.sql`～`tinycontent9.sql`）。
- **更新掛鉤位置**：本模組的更新程式在 `include/onupdate.inc.php`，由 `xoops_version.php` 檔尾直接載入（非 `include/onUpdate.php`）；異動資料表欄位時應在此檔補上相容更新邏輯。
- **既有表單驗證與渲染流程**：後台表單使用 XOOPS 核心 `$GLOBALS['xoopsSecurity']`（`getTokenHTML()`，驗證走 `include/functions.inc.php` 的 `tinyd_check_token()`），請求參數用 `Xmf\Request`，內容渲染走 `include/render_function.inc.php` 的 `tc_content_render()` 與 `TinyDTextSanitizer`；修改時需核對既有安全檢查與呼叫端（`include/display.inc.php`、`include/print.inc.php`、`preview.php`、`blocks/tinycontent_content.php`）。

## 驗證

- PHP 語法檢查（PowerShell，於模組根目錄執行，PHP 8.3 與 8.5 皆應無語法錯誤）：
  ```powershell
  Get-ChildItem -Recurse -Filter *.php | ForEach-Object { C:\Users\tad\tn\UniServerZ\core\php83\php.exe -l $_.FullName }
  Get-ChildItem -Recurse -Filter *.php | ForEach-Object { C:\Users\tad\tn\UniServerZ\core\php85\php.exe -l $_.FullName }
  ```
- 前後台頁面確認（本機 `http://localhost/`）：
  - 前台開啟 `/modules/tinyd0/index.php`（及 `print.php`），確認文章顯示與列印正常、無 PHP 或 Smarty 警告。
  - 後台開啟 `/modules/tinyd0/admin/index.php`，確認文章列表、新增／編輯（含 CkEditor）與儲存正常。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
