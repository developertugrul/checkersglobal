# API Documentation

Bu dokümantasyon, uygulamanızın API hizmetlerini nasıl kullanacağınızı açıklar.

## Kimlik Doğrulama

API'miz Laravel Sanctum kullanarak token tabanlı kimlik doğrulama sağlar. Tüm API istekleri için geçerli bir Bearer token gereklidir.

### Token Alma

1. Web arayüzünde `/settings/api-tokens` sayfasına gidin
2. Yeni bir token oluşturun
3. Token'ı güvenli bir yerde saklayın

### Token Kullanımı

API isteklerinde Authorization header'ında Bearer token kullanın:

```bash
curl -H "Authorization: Bearer YOUR_TOKEN_HERE" \
     -H "Accept: application/json" \
     https://your-domain.com/api/profile
```

## API Endpoints

### Kullanıcı Profili

#### Kullanıcı Bilgilerini Getir
```http
GET /api/profile
```

**Response:**
```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": "2024-01-01T00:00:00.000000Z",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

#### Profil Güncelle
```http
PUT /api/profile
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com"
}
```

**Response:**
```json
{
    "message": "Profile updated successfully",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### API İstatistikleri

#### Token İstatistiklerini Getir
```http
GET /api/stats
```

**Response:**
```json
{
    "total_tokens": 5,
    "active_tokens": 3,
    "expired_tokens": 2,
    "last_token_created": "2024-01-01T00:00:00.000000Z"
}
```

### Token Yönetimi

#### Token Listesi
```http
GET /api/tokens
```

#### Yeni Token Oluştur
```http
POST /api/tokens
```

**Request Body:**
```json
{
    "name": "My Mobile App",
    "abilities": ["read", "write"],
    "expires_at": "2024-12-31T23:59:59.000000Z"
}
```

#### Token Sil
```http
DELETE /api/tokens/{tokenId}
```

#### Tüm Tokenları Sil
```http
DELETE /api/tokens
```

## Örnek Kullanımlar

### JavaScript (Fetch API)
```javascript
const token = 'YOUR_TOKEN_HERE';
const baseUrl = 'https://your-domain.com/api';

// Kullanıcı profilini getir
fetch(`${baseUrl}/profile`, {
    headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
    }
})
.then(response => response.json())
.then(data => console.log(data));
```

### Python (requests)
```python
import requests

token = 'YOUR_TOKEN_HERE'
base_url = 'https://your-domain.com/api'

headers = {
    'Authorization': f'Bearer {token}',
    'Accept': 'application/json'
}

# Kullanıcı profilini getir
response = requests.get(f'{base_url}/profile', headers=headers)
data = response.json()
print(data)
```

### PHP (cURL)
```php
$token = 'YOUR_TOKEN_HERE';
$baseUrl = 'https://your-domain.com/api';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $baseUrl . '/profile');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$data = json_decode($response, true);
curl_close($ch);

print_r($data);
```

## Hata Kodları

| Kod | Açıklama |
|-----|----------|
| 200 | Başarılı |
| 201 | Oluşturuldu |
| 400 | Geçersiz İstek |
| 401 | Yetkisiz Erişim |
| 403 | Yasak |
| 404 | Bulunamadı |
| 422 | Doğrulama Hatası |
| 500 | Sunucu Hatası |

## Güvenlik Notları

1. **Token'ları güvenli saklayın** - Token'larınızı asla public kodlarda paylaşmayın
2. **HTTPS kullanın** - Tüm API isteklerinde HTTPS kullanın
3. **Token'ları düzenli yenileyin** - Güvenlik için token'larınızı düzenli olarak yenileyin
4. **Expiration kullanın** - Mümkün olduğunda token'lar için son kullanma tarihi belirleyin
5. **Gereksiz token'ları silin** - Kullanmadığınız token'ları hemen silin

## Rate Limiting

API'miz rate limiting uygular. Çok fazla istek gönderirseniz 429 (Too Many Requests) hatası alabilirsiniz.

## Destek

API ile ilgili sorularınız için lütfen destek ekibimizle iletişime geçin.
