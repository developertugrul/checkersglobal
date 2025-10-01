<?php

return [
    // General
    'Destinations' => 'Destinasyonlar',
    'Destination' => 'Destinasyon',
    'Manage your destinations and boundaries' => 'Destinasyonlarınızı ve sınırlarınızı yönetin',
    'Add Destination' => 'Destinasyon Ekle',
    'Create Destination' => 'Destinasyon Oluştur',
    'Edit Destination' => 'Destinasyon Düzenle',
    'Update Destination' => 'Destinasyonu Güncelle',
    'Delete Destination' => 'Destinasyonu Sil',
    'Back to List' => 'Listeye Dön',
    'Cancel' => 'İptal',
    'Reset' => 'Sıfırla',
    'Save' => 'Kaydet',
    'Update' => 'Güncelle',
    'Delete' => 'Sil',
    'Edit' => 'Düzenle',
    'View' => 'Görüntüle',
    'Actions' => 'İşlemler',
    'Search' => 'Ara',
    'Search destinations...' => 'Destinasyon ara...',
    'per page' => 'sayfa başına',
    'No destinations found' => 'Destinasyon bulunamadı',
    'Get started by creating your first destination.' => 'İlk destinasyonunuzu oluşturarak başlayın.',
    'Destination not found' => 'Destinasyon bulunamadı',
    'The destination you are looking for does not exist.' => 'Aradığınız destinasyon mevcut değil.',
    'Are you sure you want to delete this destination?' => 'Bu destinasyonu silmek istediğinizden emin misiniz?',

    // Form Fields
    'Destination Name' => 'Destinasyon Adı',
    'Enter destination name' => 'Destinasyon adını girin',
    'Description' => 'Açıklama',
    'Enter description (optional)' => 'Açıklama girin (isteğe bağlı)',
    'Name' => 'Ad',
    'Type' => 'Tür',
    'Coordinates' => 'Koordinatlar',
    'Created' => 'Oluşturulma',
    'Updated' => 'Güncellenme',

    // Boundary Data
    'Boundary Data' => 'Sınır Verisi',
    'Search from Nominatim' => 'Nominatim\'den Ara',
    'Or Enter GeoJSON Manually' => 'Veya GeoJSON\'u Manuel Girin',
    'Validate GeoJSON' => 'GeoJSON Doğrula',
    'Create GeoJSON' => 'GeoJSON Oluştur',
    'Update Boundary (Optional)' => 'Sınırı Güncelle (İsteğe Bağlı)',
    'Leave empty to keep the current boundary, or enter new GeoJSON to update it.' => 'Mevcut sınırı korumak için boş bırakın veya güncellemek için yeni GeoJSON girin.',
    'Boundary Preview' => 'Sınır Önizleme',
    'Current Boundary' => 'Mevcut Sınır',
    'No boundary data available' => 'Sınır verisi mevcut değil',
    'Search for a location or enter GeoJSON to see the map preview' => 'Harita önizlemesini görmek için bir konum arayın veya GeoJSON girin',

    // Map
    'Map Preview' => 'Harita Önizleme',
    'Selected Location' => 'Seçilen Konum',
    'Points' => 'Noktalar',

    // Information Sections
    'Basic Information' => 'Temel Bilgiler',
    'Current Information' => 'Mevcut Bilgiler',
    'Add a new destination with boundary data' => 'Sınır verisi ile yeni destinasyon ekle',
    'Update destination information and boundary' => 'Destinasyon bilgilerini ve sınırını güncelle',

    // Messages
    'Destination created successfully!' => 'Destinasyon başarıyla oluşturuldu!',
    'Destination updated successfully!' => 'Destinasyon başarıyla güncellendi!',
    'Destination deleted successfully!' => 'Destinasyon başarıyla silindi!',
    'Location found! You can preview it on the map.' => 'Konum bulundu! Haritada önizleyebilirsiniz.',
    'GeoJSON validated! You can preview it on the map.' => 'GeoJSON doğrulandı! Haritada önizleyebilirsiniz.',
    'Invalid GeoJSON format. Must be FeatureCollection type and contain geometry.' => 'Geçersiz GeoJSON formatı. FeatureCollection tipinde olmalı ve geometry içermelidir.',
    'GeoJSON validation failed' => 'GeoJSON doğrulaması başarısız',
    'Failed to save destination. Please try again.' => 'Destinasyon kaydedilemedi. Lütfen tekrar deneyin.',
    'Destination update failed' => 'Destinasyon güncelleme başarısız',
    'Destination delete failed' => 'Destinasyon silme başarısız',
    'An error occurred while searching.' => 'Arama sırasında bir hata oluştu.',
    'An error occurred while saving the destination.' => 'Destinasyon kaydedilirken bir hata oluştu.',
    'An error occurred while updating the destination.' => 'Destinasyon güncellenirken bir hata oluştu.',
    'An error occurred while deleting the destination.' => 'Destinasyon silinirken bir hata oluştu.',

    // Loading States
    'Creating...' => 'Oluşturuluyor...',
    'Updating...' => 'Güncelleniyor...',
    'Deleting...' => 'Siliniyor...',
    'Loading...' => 'Yükleniyor...',

    // Placeholders
    'e.g., Istanbul, Turkey' => 'örn., İstanbul, Türkiye',
    '{"type": "FeatureCollection", "features": [{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": [[[...]]]}}]}' => '{"type": "FeatureCollection", "features": [{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": [[[...]]]}}]}',

    // Validation Messages
    'Destination name is required.' => 'Destinasyon adı gereklidir.',
    'Search query or GeoJSON data is required.' => 'Arama sorgusu veya GeoJSON verisi gereklidir.',
    'GeoJSON data or search query is required.' => 'GeoJSON verisi veya arama sorgusu gereklidir.',
    'Invalid JSON format.' => 'Geçersiz JSON formatı.',
];
