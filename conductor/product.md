# Initial Concept

# 🚀 Laravel 13 + Filament v5：AI 賦能多語系商品自動上架系統

本計畫旨在利用 Google Gemini 1.5 Flash 視覺大語言模型，實作「上傳圖片即可自動辨識內容，並生成中英雙語 SEO 行銷文案」的自動化後台功能。

## 🌟 系統特色
1. **多模態視覺辨識**：支援辨識食品、商品、居家佈置等。
2. **多語系一鍵產出**：利用單次 API 請求，同時產出結構化 (JSON) 的繁體中文與英文文案。
3. **安全守門員機制**：AI 預檢圖片類型，自動阻擋自拍、迷因圖或違規圖片。
4. **極致效能優化**：上傳前自動將圖片壓縮至 1024px，將 API 傳輸時間與記憶體消耗降至最低。
5. **完美 UX 體驗**：整合 Filament 的確認彈窗與專屬的 Livewire Loading 動畫。

---

## Phase 1：基礎環境與套件安裝

在 Laravel 專案根目錄執行以下指令，安裝必備套件：

```bash
# 1. 安裝 Gemini PHP SDK
composer require google-gemini-php/client

# 2. 安裝 Intervention Image (圖片壓縮用)
composer require intervention/image

# 3. 安裝 Spatie 多語系套件與 Filament 外掛
composer require spatie/laravel-translatable
composer require filament/spatie-laravel-translatable-plugin:"^3.0"
```