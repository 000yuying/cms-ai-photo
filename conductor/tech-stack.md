# 技術棧 (Technology Stack)

本專案採用現代化的 PHP 生態系與 AI 工具，確保開發效率與系統穩定性。

## 程式語言 (Languages)
- **PHP 8.4+**: 利用最新的 PHP 特性（如 Constructor Property Promotion 與加強的型別系統）。

## 後端框架 (Backend Framework)
- **Laravel 13**: 提供穩定的核心架構、Eloquent ORM 與完善的測試工具。

## 管理介面 (Admin UI)
- **Filament v5 + Livewire v4**: 高效的後台管理介面，結合 Livewire 提供豐富的即時互動體驗。

## 資料庫 (Database)
- **SQLite**: 輕量級且易於管理的資料庫，適合 MVP 階段快速部署與開發。

## AI 與 SDKs (AI Integration)
- **Google Gemini 1.5 Flash**: 核心 AI 引擎，負責多模態視覺辨識與多語系文案生成。
- **google-gemini-php/client**: 官方推薦的 PHP SDK。
- **Laravel Boost**: 官方 AI 輔助開發套件，提供精確的專案上下文與 MCP 伺服器支援。

## 圖片處理 (Image Processing)
- **Intervention Image v4**: 負責圖片壓縮 (1024px) 與格式轉換。

## 國際化 (Internationalization)
- **Spatie Translatable**: 支援模型欄位的多語系 (繁體中文、英文) 存儲。

## 品質與安全 (QA & Security)
- **PHPUnit 12**: 用於 TDD 測試驅動開發。
- **Laravel Pint**: 程式碼風格自動格式化工具。
