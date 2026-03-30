# Track: 實作 AI 商品自動上架核心功能 (MVP) - Specification

## 1. 簡介
本軌道旨在實作一個基於 AI 的自動化商品上架系統，利用 Google Gemini 1.5 Flash 處理上傳圖片並生成中英雙語 SEO 文案。

## 2. 功能需求
- **圖片上傳與壓縮**: 自動將圖片壓縮至 1024px，支援多種常見格式。
- **AI 視覺辨識**: 整合 Gemini 1.5 Flash 識別商品內容（如類型、特徵、適用場景）。
- **多語系文案生成**: 單次請求產出結構化 (JSON) 的繁體中文與英文 SEO 文案。
- **內容審核與修改**: 整合 Filament 後台提供文案預覽與編輯功能。

## 3. 技術規格
- **後端**: Laravel 13 (PHP 8.4+)
- **UI**: Filament v5 + Livewire
- **AI**: `google-gemini-php/client` SDK
- **資料處理**: Spatie Translatable 套件

## 4. 驗證標準
- 圖片上傳後成功壓縮並存儲。
- Gemini API 回傳有效的 JSON 結構。
- 模型欄位成功存入多語系文案。
- Filament 介面正確顯示 AI 生成結果且可編輯。
