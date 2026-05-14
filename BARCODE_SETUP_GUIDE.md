# Barcode Scanner Setup Guide

## Overview
The barcode scanner system has been fixed to properly read and search for books using barcodes, ISBN numbers, and QR codes.

## What Was Fixed

### 1. **Barcode Scanner Interface** (`barcode_scanner.php`)
- Improved Quagga.js configuration for better barcode detection
- Added better error handling and user feedback
- Simplified the book lookup process
- Enhanced manual input functionality

### 2. **API Improvements** (`api/qrcode.php`)
- Added new `search_book` action that searches by:
  - Barcode number
  - ISBN
  - QR code data
  - Book ID
- Improved error handling and response messages

### 3. **Barcode Generation Tool** (`generate_barcodes.php`)
- New admin/librarian tool to generate barcodes for all books
- Shows statistics on books with/without barcodes
- Batch generation capability

## How to Use

### For Users - Scanning Books

1. **Navigate to Barcode Scanner**
   - Go to Dashboard → Barcode Scanner
   - Or visit `barcode_scanner.php`

2. **Using Camera Scanner**
   - Click "Start Scanner"
   - Point your device camera at a book barcode or QR code
   - The system will automatically detect and look up the book

3. **Using Manual Input**
   - Enter the barcode number, ISBN, or QR code data in the text field
   - Click "Lookup Book" or press Enter
   - Book details will appear below

4. **Book Actions**
   - View book details
   - Borrow available books
   - Return borrowed books

### For Admins/Librarians - Generating Barcodes

1. **Generate Barcodes for All Books**
   - Go to `generate_barcodes.php`
   - Click "Generate All Barcodes"
   - The system will create barcodes for all books without them

2. **View Barcode Status**
   - See which books have barcodes
   - See which books still need barcodes
   - Track generation progress

## Barcode Format

### Barcode Numbers
- **If ISBN exists**: Uses the ISBN as the barcode
- **If no ISBN**: Generates format: `LIB[timestamp][book_id]`
  - Example: `LIB123456001` (LIB + 6-digit timestamp + 4-digit book ID)

### QR Codes
- Contains encoded book information (ID, ISBN, timestamp)
- Base64 encoded JSON format
- Can be scanned by any QR code reader

## Database Fields

The `books` table now uses:
- `barcode` - The barcode number (unique)
- `qr_code` - The QR code data (unique)

## Supported Barcode Types

The scanner can read:
- Code 128
- EAN (13 and 8 digit)
- Code 39
- Code 39 VIN
- Codabar
- UPC (A and E)
- Interleaved 2 of 5

## Troubleshooting

### Scanner Not Detecting Barcodes
1. Ensure good lighting
2. Hold the barcode steady in front of the camera
3. Try switching cameras (back/front)
4. Use manual input as alternative

### Book Not Found
1. Check if the barcode/ISBN is correct
2. Verify the book exists in the system
3. Generate barcodes if not already done
4. Try searching by book title instead

### Permission Denied
- Only admins and librarians can generate barcodes
- Regular users can only scan and view books

## API Endpoints

### Search Book
```
GET/POST api/qrcode.php?action=search_book&code=[barcode|isbn|qr_code]
```

Response:
```json
{
  "success": true,
  "book": {
    "id": 1,
    "isbn": "978-0-7432-7356-5",
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "barcode": "978-0-7432-7356-5",
    ...
  },
  "status": {
    "available_copies": 2,
    "total_copies": 3,
    "borrowed_count": 1
  },
  "scanned_at": "2024-01-15 10:30:45"
}
```

### Generate Book QR
```
POST api/qrcode.php
{
  "action": "generate_book_qr",
  "book_id": 1
}
```

## Next Steps

1. **Generate Barcodes**: Visit `generate_barcodes.php` to create barcodes for all books
2. **Print Barcodes**: Print the generated barcodes and attach to physical books
3. **Test Scanner**: Use `barcode_scanner.php` to test scanning
4. **Train Users**: Show users how to use the scanner

## Notes

- The scanner works best with physical barcodes on books
- QR codes can be generated and printed for each book
- Manual input is always available as a fallback
- The system stores barcode data in the database for quick lookups
