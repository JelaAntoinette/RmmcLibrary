<?php
/**
 * Simple QR Code Generator
 * This is a basic implementation. For production, consider using a library like phpqrcode
 */

class QRCodeGenerator {
    
    /**
     * Generate QR code data for a book
     */
    public static function generateBookQRData($bookId, $isbn = null) {
        $data = [
            'type' => 'book',
            'id' => $bookId,
            'isbn' => $isbn,
            'timestamp' => time()
        ];
        
        return base64_encode(json_encode($data));
    }
    
    /**
     * Generate QR code image using QR Server API (more reliable than Google Charts)
     */
    public static function generateQRImage($data, $size = 200) {
        $encodedData = urlencode($data);
        $url = "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encodedData}";
        
        return $url;
    }
    
    /**
     * Generate QR code for a book
     */
    public static function generateBookQR($bookId, $isbn = null, $size = 200) {
        $qrData = self::generateBookQRData($bookId, $isbn);
        $qrImageUrl = self::generateQRImage($qrData, $size);
        
        return [
            'data' => $qrData,
            'image_url' => $qrImageUrl,
            'book_id' => $bookId
        ];
    }
    
    /**
     * Parse QR code data
     */
    public static function parseQRData($qrData) {
        try {
            $decoded = base64_decode($qrData);
            $data = json_decode($decoded, true);
            
            if ($data && isset($data['type']) && $data['type'] === 'book') {
                return $data;
            }
            
            return false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Generate barcode data for a book
     */
    public static function generateBarcode($bookId, $isbn = null) {
        // Use ISBN if available, otherwise generate a unique barcode
        if ($isbn) {
            return $isbn;
        }
        
        // Generate a unique barcode: LIB + timestamp + book_id
        $timestamp = substr(time(), -6); // Last 6 digits of timestamp
        $bookIdPadded = str_pad($bookId, 4, '0', STR_PAD_LEFT);
        
        return 'LIB' . $timestamp . $bookIdPadded;
    }
    
    /**
     * Generate barcode image using Barcode.tec-it.com API (more reliable)
     */
    public static function generateBarcodeImage($barcode, $width = 300, $height = 100) {
        $encodedBarcode = urlencode($barcode);
        $url = "https://barcode.tec-it.com/barcode.ashx?data={$encodedBarcode}&code=Code128&dpi=96&databar=false&height={$height}&width={$width}";
        
        return $url;
    }
    
    /**
     * Generate both QR code and barcode for a book
     */
    public static function generateBookCodes($bookId, $isbn = null, $qrSize = 200, $barcodeWidth = 300, $barcodeHeight = 100) {
        $qrCode = self::generateBookQR($bookId, $isbn, $qrSize);
        $barcode = self::generateBarcode($bookId, $isbn);
        $barcodeImage = self::generateBarcodeImage($barcode, $barcodeWidth, $barcodeHeight);
        
        return [
            'qr_code' => $qrCode,
            'barcode' => $barcode,
            'barcode_image' => $barcodeImage
        ];
    }
}
?>
