# Image Storage Changes - Public/Supplies Directory

## Overview
Changed the image storage system to save supply images directly to `public/supplies` instead of `storage/app/public/supplies`. This eliminates the need to run `php artisan storage:link` on Hostinger or any hosting platform.

## Changes Made

### 1. Controller Changes (`SuppliesCategoryController.php`)

#### Store Supply (Line 159-165)
**Before:**
```php
if ($request->hasFile('supply_img')) {
    $validated['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
}
```

**After:**
```php
if ($request->hasFile('supply_img')) {
    // Save directly to public/supplies folder
    $file = $request->file('supply_img');
    $fileName = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('supplies'), $fileName);
    $validated['supply_img'] = 'supplies/' . $fileName;
}
```

#### Update Supply (Line 205-216)
**Before:**
```php
if ($request->hasFile('supply_img')) {
    if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
        Storage::disk('public')->delete($supply->supply_img);
    }
    $data['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
}
```

**After:**
```php
if ($request->hasFile('supply_img')) {
    // Delete old image from public folder if exists
    if ($supply->supply_img && file_exists(public_path($supply->supply_img))) {
        unlink(public_path($supply->supply_img));
    }

    // Save new image directly to public/supplies folder
    $file = $request->file('supply_img');
    $fileName = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('supplies'), $fileName);
    $data['supply_img'] = 'supplies/' . $fileName;
}
```

#### Delete Supply (Line 228-231)
**Before:**
```php
if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
    Storage::disk('public')->delete($supply->supply_img);
}
```

**After:**
```php
// Delete image from public folder if exists
if ($supply->supply_img && file_exists(public_path($supply->supply_img))) {
    unlink(public_path($supply->supply_img));
}
```

### 2. View Changes

All views were updated to remove the `'storage/' .` prefix from asset paths:

#### Admin Views
- **`resources/views/admin/supplies.blade.php`** (Lines 160, 272)
  - Changed: `asset('storage/' . $supply->supply_img)` 
  - To: `asset($supply->supply_img)`

#### Teacher Views
- **`resources/views/teacher/dashboard.blade.php`** (Line 121)
  - Changed: `asset('storage/' . $supply->supply_img)`
  - To: `asset($supply->supply_img)`

- **`resources/views/teacher/supplies.blade.php`** (Line 54)
  - Changed: `asset('storage/' . $supply->supply_img)`
  - To: `asset($supply->supply_img)`

- **`resources/views/teacher/cart/index.blade.php`** (Line 49)
  - Changed: `asset('storage/' . $item->supply->supply_img)`
  - To: `asset($item->supply->supply_img)`

### 3. Directory Structure
Created the `public/supplies` directory to store images:
```
public/
└── supplies/
    └── [uploaded images will be stored here]
```

## How It Works Now

### Image Upload Flow:
1. User uploads an image via the admin panel
2. Image is saved directly to `public/supplies/` with a timestamped filename
3. Database stores the path as `supplies/filename.jpg`
4. Views display the image using `asset($supply->supply_img)` which resolves to `public/supplies/filename.jpg`

### Image Access:
- **Old way:** `http://yoursite.com/storage/supplies/image.jpg` (required symlink)
- **New way:** `http://yoursite.com/supplies/image.jpg` (direct access, no symlink needed)

## Benefits

1. **No Symlink Required:** Works on Hostinger and other shared hosting without needing SSH access
2. **Direct Access:** Images are directly accessible from the public folder
3. **Simpler Deployment:** No need to run `php artisan storage:link` after deployment
4. **Better Compatibility:** Works on all hosting platforms without special configuration

## Migration Notes

If you have existing images in `storage/app/public/supplies`, you'll need to:

1. Copy them to `public/supplies`:
   ```bash
   cp -r storage/app/public/supplies/* public/supplies/
   ```

2. Update the database to remove the `supplies/` prefix from paths (if needed):
   ```sql
   UPDATE supplies SET supply_img = REPLACE(supply_img, 'supplies/', 'supplies/') WHERE supply_img IS NOT NULL;
   ```

## Important Notes

- The `public/supplies` directory must be writable by the web server
- Image filenames are prefixed with timestamp to avoid conflicts
- Old images in `storage/app/public/supplies` can be safely deleted after migration
- The Storage facade is no longer used for supply images
