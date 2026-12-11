# ERD OrrikaWeb

```mermaid
erDiagram
    USERS ||--o{ SERVICES : "artist membuat"
    USERS ||--o{ ORDERS : "client memesan"
    USERS ||--o{ ORDERS : "artist menerima"
    SERVICES ||--o{ ORDERS : "dipesan"
    ORDERS ||--o{ ORDER_FILES : "punya"
    USERS ||--o{ ORDER_FILES : "mengunggah"
    USERS ||--o{ CONVERSATIONS : "client"
    USERS ||--o{ CONVERSATIONS : "artist"
    CONVERSATIONS ||--o{ MESSAGES : "berisi"
    USERS ||--o{ NOTIFICATIONS : "menerima"

    USERS { id id PK  string name  string username  string email  string role "client|artist"  text bio }
    SERVICES { id id PK  int user_id FK  string title  string category  int price  int delivery_days  int max_revisions  bool is_open }
    ORDERS { id id PK  string code  int client_id FK  int artist_id FK  int service_id FK  text brief  int price  string status  int revisions_used }
    ORDER_FILES { id id PK  int order_id FK  int user_id FK  string type "reference|sketch|final"  string path }
    CONVERSATIONS { id id PK  int client_id FK  int artist_id FK }
    MESSAGES { id id PK  int conversation_id FK  int sender_id FK  text body  datetime read_at }
```

## Daftar route penting
| Method | URL | Fungsi |
|---|---|---|
| GET | `/`, `/explore`, `/services/{id}`, `/artists/{username}` | Halaman publik |
| GET | `/dashboard` | Dashboard sesuai role |
| GET/POST | `/services/{id}/order` | Form & simpan pesanan (client) |
| GET | `/orders/{id}` | Detail + tracking |
| POST | `/orders/{id}/{accept\|reject\|pay\|cancel\|revision\|complete}` | Transisi status |
| POST | `/orders/{id}/files` | Upload referensi / sketsa / final |
| GET/POST | `/notifications…` | Daftar, buka, tandai dibaca |
| GET/POST | `/chat…` | Percakapan & pesan (JSON) |
| CRUD | `/artist/services` | Kelola layanan (khusus artist) |
