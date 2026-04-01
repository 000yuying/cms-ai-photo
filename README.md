# 🚀 AI 賦能多語系商品自動上架系統 (MVP)

本專案是一個基於 Laravel 13 與 Filament v5 的自動化後台系統，旨在利用 Google Gemini 1.5 Flash 視覺大語言模型，實現「上傳圖片即可自動辨識內容，並生成中英雙語 SEO 行銷文案」的功能。

## 🌟 核心功能

*   **AI 視覺辨識**：上傳圖片後，一鍵觸發 Gemini AI 分析商品特徵。
*   **多語系自動生成**：單次請求同時產出結構化 (JSON) 的繁體中文與英文 SEO 標題與描述。
*   **智慧圖片處理**：自動將上傳圖片壓縮至 1024px，兼顧效能與 API 傳輸效率。
*   **專業後台管理**：整合 Filament v5 提供現代化的商品管理介面與多語系分頁切換。
*   **AI 輔助開發**：整合 **Laravel Boost**，提供精確的專案上下文與 MCP 伺服器支援。

## 🛠 技術棧

*   **後端**：Laravel 13 (PHP 8.4+)
*   **管理介面**：Filament v5 + Livewire v4
*   **AI SDK**：`google-gemini-php/client` (Gemini 1.5 Flash)
*   **圖片處理**：Intervention Image v4
*   **開發輔助**：Laravel Boost, Laravel Pint

## 🚀 快速開始

### 1. 安裝環境
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 2. 設定 API Key
在 `.env` 檔案中填入您的 Google Gemini API Key：
```env
GEMINI_API_KEY=your_api_key_here
```

### 3. 初始化資料庫與儲存空間
```bash
touch database/database.sqlite
php artisan migrate
php artisan storage:link
```

### 4. 啟動服務
```bash
php artisan serve
```
存取後台：`http://localhost:8000/admin/products`

## 🧪 品質保證

本專案採用 TDD 流程開發，確保核心邏輯穩定。
```bash
php artisan test
```
最新審核報告請參閱：[docs/audit-report.md](./docs/audit-report.md)

## 📄 授權協議
本專案遵循 MIT 授權。
