# TODO - Book Cover & Content Upload Fix

## Task Summary

Fix cover image upload issue and add content (PDF/text) upload feature for book reading

## Implementation Completed:

### Step 1: Fix Cover Image Column Name ✅

- [x] Update BookController.php to use `cover` instead of `cover_image`
- [x] Update admin create.blade.php field name
- [x] Update admin edit.blade.php field name
- [x] Update user book-detail.blade.php to use `cover`
- [x] Update user books/index.blade.php to use `cover`
- [x] Update user my-loans.blade.php to use `cover`
- [x] Update admin books/show.blade.php to use `cover`

### Step 2: Add Content Upload to Admin Views ✅

- [x] Add content upload field to admin/books/create.blade.php
- [x] Add content upload field to admin/books/edit.blade.php (with existing content display)
- [x] Added Max Borrow Days & Fine per Day fields to admin create/edit

### Step 3: Features Ready ✅

- Cover image upload (max 2MB, jpeg/png/jpg/gif)
- Content/PDF upload (max 20MB, pdf/txt)
- User can read/browse content from book detail page
- User can access content from my-loans page when book is borrowed

## Files Edited:

1. app/Http/Controllers/Admin/BookController.php
2. resources/views/admin/books/create.blade.php
3. resources/views/admin/books/edit.blade.php
4. resources/views/admin/books/show.blade.php
5. resources/views/user/book-detail.blade.php
6. resources/views/user/books/index.blade.php
7. resources/views/user/my-loans.blade.php
8. config/filesystems.php

### Additional Updates:

- Removed "Lokasi Rak" field from book forms
- Fixed year → publication_year mapping
- Added modal notification for return book confirmation (beautiful UI instead of basic alert)
- Removed "Baca Buku" button from book detail page (user must borrow first)
- Kept "Baca Buku" button in my-loans page (only shows when book is borrowed)
