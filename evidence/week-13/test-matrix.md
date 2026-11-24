# Test Matrix Week 13 - Search, Filter, Pagination

| No | Skenario | Langkah | Expected | Actual | Status |
|----|----------|---------|----------|--------|--------|
| 1 | 0 hasil | Cari keyword yang tidak ada. | Empty state tampil, tanpa error. | Muncul pesan "Tidak ada kursus..." | Pass |
| 2 | 1 hasil | Cari code/name yang unik. | Tepat 1 Course tampil. | Muncul 1 data (Laravel Dasar). | Pass |
| 3 | >10 hasil | Cari/filter minimal 11 data. | Page 1 max 10 + pagination. | Muncul 10 data + tombol page 2. | Pass |
| 4 | Keyword spasi | Cari: "Web Modern". | Keyword terbaca benar. | Data sesuai keyword muncul. | Pass |
| 5 | Filter + page 2 | Pilih status lalu page 2. | q/status tetap terjaga. | URL tetap membawa parameter. | Pass |