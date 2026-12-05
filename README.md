# AI 商品管理系統

以 Laravel 13 與 Filament 5 打造的商品管理後台。上傳商品圖片後，系統會透過 AI 產生繁體中文與英文的商品標題及 SEO 描述，協助使用者完成商品建檔與上架前的文案準備。

目前為 MVP（最小可行產品），重點是驗證「圖片 → 雙語文案 → 人工確認 → 儲存商品」的工作流程。現階段的成果是儲存在本系統的商品資料，尚未串接電商平台發布商品。

> SEO 描述是供搜尋引擎與使用者理解商品的簡短介紹。本專案協助產生文案草稿，搜尋排名與內容正確性仍需另外評估。

## 閱讀指引

| 你想了解的事情 | 建議先看 |
| --- | --- |
| 專案用途、使用流程與功能範圍 | [操作流程](#操作流程)、[功能與目前限制](#功能與目前限制) |
| 如何安排驗收與回報問題 | [QA 驗收參考](#qa-驗收參考) |
| 如何在自己的電腦上啟動專案 | [開發環境與安裝](#開發環境與安裝) |
| AI 設定、測試與程式位置 | [AI 服務設定](#ai-服務設定)、[自動化測試](#自動化測試)、[程式導覽](#程式導覽) |

## 操作流程

使用者需要後台帳號；環境與帳號的建立方式見下方安裝說明。

1. **登入後台**：進入商品列表，新增一筆商品。
2. **上傳圖片**：選擇可清楚辨識商品的圖片。
3. **產生文案**：點選「AI 自動生成文案」，等待結果。
4. **確認兩種語言**：分別查看「繁體中文」與「English」分頁，檢查標題和描述，依實際商品資訊修改。
5. **儲存商品**：確認後送出表單，再從列表開啟商品，確認圖片及文案已保存。

例如，上傳一張背包照片後，AI 會提供中英文標題及描述草稿。使用者確認品牌、材質、容量等資訊後，再儲存商品。**AI 生成只會填入表單，仍需送出表單才會儲存商品資料。** 重新生成會替換表單內目前的中英文文案，已手動修改的內容請先保留副本。

## 功能與目前限制

### 已有功能

| 功能 | 實際行為 |
| --- | --- |
| 圖片辨識與文案生成 | 將圖片傳送至設定的 AI 服務，取得商品文案 |
| 中英雙語內容 | 同時產生繁體中文與英文標題及 SEO 描述，並可分別修改 |
| 圖片壓縮 | 等比例縮小圖片，最長邊不超過 1024px；較小的圖片不會放大，處理後以 JPEG 編碼 |
| 商品管理 | 新增、查看、修改、刪除商品，以及從列表搜尋中英文標題 |
| 操作提示 | 提示尚未上傳圖片、AI 設定缺漏、生成成功或生成失敗 |

### 使用前需了解

- **文案需要人工審核**：AI 可能誤判商品資訊。品牌、規格、材質與行銷宣稱需以實際商品為準。
- **目前只處理兩種語言**：表單提供繁體中文與英文欄位；兩種語言的商品標題皆為必填。
- **生成需要等待外部服務**：目前在操作當下等待 AI 回傳，速度與成功率會受網路、模型可用性及帳號配額影響。
- **圖片會傳送至第三方 AI 服務**：測試與操作時，請使用可提供給該服務處理的圖片。
- **電商營運流程尚未整合**：目前未提供電商平台發布、價格、庫存或訂單管理功能。
- **切換 AI 服務仍有限制**：程式已有 Gemini、OpenRouter 與 Groq 的服務實作，但後台按鈕仍會檢查 Gemini 金鑰，詳見 [AI 服務設定](#ai-服務設定)。

## QA 驗收參考

請先準備可登入的測試環境、有效的 AI 設定，以及一張商品測試圖片。以下是人工驗收建議，不代表所有情境都已有自動化測試覆蓋。

| 情境 | 操作方式 | 預期結果 |
| --- | --- | --- |
| 正常生成 | 上傳圖片後點選生成按鈕 | 出現「文案已自動生成」，兩個語言分頁填入對應文案 |
| 尚未上傳圖片 | 不選圖片，直接點選生成按鈕 | 出現「請先上傳圖片」 |
| 未設定 Gemini 金鑰 | 由工程師清空測試環境的金鑰並清除設定快取，再點選生成 | 出現「AI 配置錯誤」，提示設定 `GEMINI_API_KEY` |
| 外部 AI 服務失敗 | 在測試環境使用無效金鑰等方式觸發失敗 | 出現「生成失敗」及錯誤說明，不顯示生成成功 |
| 必填欄位驗證 | 清空任一語言的商品標題後送出 | 表單提示必填，無法完成儲存 |
| 人工修改與儲存 | 修改 AI 產生的文案後儲存，再重新開啟 | 顯示使用者修改後的中英文內容 |
| 圖片縮放 | 分別上傳 2000 × 1500 與 500 × 375 的圖片並儲存 | 儲存的圖片分別為 1024 × 768 與 500 × 375 |
| 商品搜尋 | 儲存商品後，以中文或英文標題搜尋 | 列表可找到對應商品 |

AI 每次產生的文字可能不同，驗收時應檢查「是否填入正確語言的欄位、內容是否合理、能否修改及儲存」，不宜要求文案逐字相同。

回報問題時，請附上操作步驟、預期與實際結果、發生時間、使用的 AI 服務與模型，以及畫面上的錯誤訊息；不要附上 API 金鑰。

## 技術組成

| 技術 | 在專案中的用途 |
| --- | --- |
| PHP 8.4+、Laravel 13 | 執行後端邏輯、管理設定與存取資料庫 |
| Filament 5、Livewire 4 | 提供管理後台、表單與互動操作 |
| Gemini／OpenRouter／Groq | 分析商品圖片並產生文案；預設使用 Gemini |
| Spatie Laravel Translatable | 讓同一筆商品保存不同語言的標題與描述 |
| Intervention Image 4、GD | 縮放與壓縮圖片 |
| SQLite | 預設的本機開發資料庫 |
| Vite、Node.js、npm | 建置前端資源 |
| PHPUnit 12、Laravel Pint | 執行自動化測試與統一 PHP 程式格式 |

## 開發環境與安裝

以下指令適用於 macOS／Linux，請在專案根目錄執行。本節以本機開發環境為例。

### 1. 準備工具

- PHP 8.4 以上，並啟用 GD、SQLite／PDO SQLite 及 Composer 要求的其他擴充。
- Composer：安裝 PHP 套件。
- Node.js 與 npm：安裝及建置前端資源，版本需符合 Vite 8 的套件要求。
- 可使用的 Gemini API 金鑰，以及連線至 AI 服務的網路環境。

### 2. 安裝套件與建立環境設定

```bash
composer install
cp .env.example .env
```

`.env` 是本機的環境設定檔，用來放資料庫連線與 API 金鑰等資訊，不應提交至 Git。

**目前範本有一項需要手動修正的格式問題**：複製後，請刪除 `.env` 最後那行以字面文字 `\nAI_DRIVER=gemini\n...` 開頭的內容。將以下設定各自寫成獨立的一行；已有相同名稱的設定請直接修改，避免重複：

```dotenv
DB_CONNECTION=sqlite
FILESYSTEM_DISK=public
AI_DRIVER=gemini
GEMINI_API_KEY=請填入你的實際金鑰
```

`FILESYSTEM_DISK=public` 用來讓後台上傳與圖片讀取使用相同的公開儲存空間。此範例使用 SQLite，請保留範本中 `DB_DATABASE` 的註解狀態，使用預設的 `database/database.sqlite` 檔案。

### 3. 初始化資料庫與圖片儲存空間

```bash
php artisan key:generate --no-interaction
touch database/database.sqlite
php artisan migrate --no-interaction
php artisan storage:link --no-interaction
```

這些指令會建立應用程式金鑰、建立資料表，並讓瀏覽器能讀取商品圖片。

### 4. 建置前端並建立後台帳號

```bash
npm install
npm run build
php artisan make:filament-user
```

最後一個指令會互動詢問名稱、Email 與密碼，請建立自己要使用的本機後台帳號。

### 5. 啟動與登入

```bash
php artisan serve
```

依終端機顯示的服務網址，將 `.env` 的 `APP_URL` 設為相同值，包含連接埠。在另一個終端機執行以下指令，讓修改後的設定生效：

```bash
php artisan config:clear --no-interaction
```

在該服務網址後加上 `/admin/login` 登入，再進入 `/admin/products` 查看商品列表。

若需要開發時即時更新前端畫面，可在另一個終端機執行 `npm run dev`。

## AI 服務設定

API 是程式與外部服務交換資料的介面；API 金鑰則用來識別服務帳號。請由工程師或環境管理者設定，PM 與 QA 不需修改程式即可使用已設定好的環境。

| `AI_DRIVER` 值 | 必要金鑰 | 模型設定 |
| --- | --- | --- |
| `gemini`（預設） | `GEMINI_API_KEY` | 目前程式指定 `gemini-2.0-flash-lite`，未提供環境變數切換 |
| `openrouter` | `OPENROUTER_API_KEY` | 以 `OPENROUTER_MODEL` 設定，預設為 `openrouter/free` |
| `groq` | `GROQ_API_KEY` | 以 `GROQ_MODEL` 設定，預設為 `llama-3.2-11b-vision-preview` |

以上模型名稱反映目前程式設定，不代表外部服務仍提供該模型或目前帳號可使用。圖片分析需要支援圖片輸入的模型，首次設定後應實際測試一次生成流程。

**目前的切換限制**：後台生成按鈕仍固定檢查 `GEMINI_API_KEY`。即使 `AI_DRIVER` 改成 OpenRouter 或 Groq，缺少 Gemini 金鑰仍會被阻擋；切換時也必須設定所選服務自己的金鑰。其他服務已有程式實作，但後台的設定檢查仍待調整。

修改 `.env` 後，請執行 `php artisan config:clear --no-interaction`。

## 自動化測試

目前測試涵蓋圖片縮放、雙語商品資料、AI 輸入驗證、Gemini／OpenRouter 回應解析與錯誤處理，以及後台生成流程。

執行指定檔案，例如圖片壓縮測試：

```bash
php artisan test --compact tests/Unit/Services/ImageCompressionServiceTest.php
```

執行全部測試：

```bash
php artisan test --compact
```

測試設定使用記憶體中的 SQLite 資料庫。AI 相關測試使用模擬回應，不需要真的向外部服務生成文案；測試通過仍需搭配實際環境的 AI 連線與人工驗收，才能確認完整流程可用。

## 常見問題

| 問題 | 建議檢查方式 |
| --- | --- |
| 顯示「AI 配置錯誤」 | 確認 `.env` 有 `GEMINI_API_KEY`，且已清除設定快取 |
| 顯示「生成失敗」 | 依錯誤訊息確認金鑰、配額、模型可用性與網路；工程師可查看 `storage/logs/laravel.log` |
| 文案為空或語言不完整 | 檢查模型輸出；目前並非所有缺漏欄位都會被視為生成失敗，請人工補齊並回報 |
| 商品圖片無法顯示 | 確認 `FILESYSTEM_DISK=public`、`APP_URL` 與目前服務網址一致，且已執行 `storage:link` |
| 提示找不到 Vite manifest | 執行 `npm install`、`npm run build`，或在開發時啟動 `npm run dev` |
| 無法登入後台 | 確認已建立後台帳號，並使用建立時輸入的 Email 與密碼 |

## 程式導覽

供初次接手的工程師定位主要功能：

| 位置 | 負責內容 |
| --- | --- |
| [`app/Filament/Resources/ProductResource.php`](app/Filament/Resources/ProductResource.php) | 商品表單、列表與 AI 生成按鈕 |
| [`app/Actions/GenerateProductContentAction.php`](app/Actions/GenerateProductContentAction.php) | 檢查圖片資料並呼叫 AI 服務 |
| [`app/Contracts/AIServiceInterface.php`](app/Contracts/AIServiceInterface.php) | 定義各 AI 服務共同提供的操作 |
| [`app/Services/`](app/Services/) | AI 串接與圖片壓縮 |
| [`app/DTOs/AIProductContent.php`](app/DTOs/AIProductContent.php) | 封裝 AI 產生的中英文文案，供表單使用 |
| [`app/Models/Product.php`](app/Models/Product.php) | 商品資料與多語言欄位 |
| [`app/Providers/AppServiceProvider.php`](app/Providers/AppServiceProvider.php) | 依設定選擇 AI 服務 |
| [`config/services.php`](config/services.php) | AI 金鑰、模型與服務選項 |
| [`tests/`](tests/) | 單元與功能測試 |

## 其他資訊

- [2026-03-30 專案審核報告](docs/audit-report.md)：保留當時的檢查結果，非目前版本的最新驗證結果。
- 授權：專案於 `composer.json` 宣告使用 MIT 授權。
