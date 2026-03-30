# Track: 實作 AI 商品自動上架核心功能 (MVP) - Implementation Plan

## Phase 1: 基礎環境與套件安裝 [checkpoint: aeab999]
- [x] Task: 安裝 Laravel 13 環境與必備套件 (Composer requirements) cd3e3fa
    - [x] 安裝 `google-gemini-php/client`
    - [x] 安裝 `intervention/image`
    - [x] 安裝 `spatie/laravel-translatable`
- [x] Task: 配置資料庫與 Spatie 多語系設定 aff4fec
    - [x] 執行 migration 並設定模型基類
- [x] Task: Conductor - User Manual Verification 'Phase 1: 基礎環境與套件安裝' (Protocol in workflow.md) aeab999

## Phase 2: AI 核心邏輯實作 (TDD) [checkpoint: 5b947c8]
- [x] Task: 實作圖片壓縮服務類別 (ImageCompressionService) 3c641b4
    - [x] 撰寫單元測試驗證壓縮至 1024px 的邏輯
    - [x] 實作壓縮邏輯
- [x] Task: 實作 Gemini AI 服務類別 (GeminiAIService) b7f12b6
    - [x] 撰寫單元測試驗證單次請求生成 JSON 的邏輯
    - [x] 實作 Gemini API 串運用與錯誤處理
- [x] Task: Conductor - User Manual Verification 'Phase 2: AI 核心邏輯實作 (TDD)' (Protocol in workflow.md) 5b947c8

## Phase 3: Filament 後台介面開發 [checkpoint: b1e02d9]
- [x] Task: 建立商品資源 (ProductResource) 與欄位設定 0b029c4
    - [x] 設定多語系欄位 (Title, SEO Description)
    - [x] 設定 FileUpload 欄位並掛載壓縮處理
- [x] Task: 實作自動生成按鈕與 Livewire 動畫 893ac77
    - [x] 在 Resource 介面增加 Action 並觸發 AI 服務
    - [x] 實作 Loading 提示
- [x] Task: Conductor - User Manual Verification 'Phase 3: Filament 後台介面開發' (Protocol in workflow.md) b1e02d9

## Phase 4: 品質保證與最終稽核 [checkpoint: 8894538]
- [x] Task: 執行全量測試並驗證覆蓋率是否達 90% 6a606aa
- [x] Task: Conductor - User Manual Verification 'Phase 4: 品質保證與最終稽核' (Protocol in workflow.md) 8894538
