# Setup Guide - Tailwind CSS Build Process

## Prerequisites

Make sure you have **Node.js** and **npm** installed on your system:
- Download from: https://nodejs.org/
- Verify installation: `node --version` and `npm --version`

---

## Installation

### Step 1: Install Dependencies

Navigate to the project root directory and run:

```bash
npm install
```

This will create a `node_modules/` folder and install:
- **tailwindcss** - CSS framework
- **postcss** - CSS processor
- **autoprefixer** - Browser compatibility

### Step 2: Verify Installation

Check that the following files exist in your project root:
- ✅ `package.json`
- ✅ `tailwind.config.js`
- ✅ `postcss.config.js`
- ✅ `src/assets/css/input.css`
- ✅ `node_modules/` (folder created after `npm install`)

---

## Development Workflow

### Option 1: Watch Mode (Recommended for Development)

While working on your project, run:

```bash
npm run dev
```

or

```bash
npm run watch
```

This command:
- Watches for changes in `input.css` and PHP/HTML files
- Automatically compiles to `output.css`
- Rebuilds instantly when you save files
- **Keep this running while developing**

### Option 2: One-Time Build

When you're ready to deploy, build the production CSS:

```bash
npm run build
```

This creates a **minified** `output.css` file optimized for production.

---

## Using the Compiled CSS

### Update All PHP Files

Change all references from CDN to the local compiled CSS file:

**Old (CDN - remove this line):**
```html
<script src="https://cdn.tailwindcss.com"></script>
```

**New (local compiled CSS - use this instead):**
```html
<link rel="stylesheet" href="../../src/assets/css/output.css">
```

### Example - Login Page

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- Use compiled CSS instead of CDN -->
    <link rel="stylesheet" href="../../src/assets/css/output.css">
</head>
<body>
    <!-- Your HTML here -->
</body>
</html>
```

---

## File Structure

```
attendance tracking system_metro/
├── package.json                      # NPM configuration
├── tailwind.config.js                # Tailwind configuration
├── postcss.config.js                 # PostCSS configuration
├── .gitignore                        # Git ignore rules
├── node_modules/                     # NPM dependencies (auto-created)
├── src/
│   └── assets/
│       └── css/
│           ├── input.css             # Source CSS (edit this)
│           └── output.css            # Compiled CSS (auto-generated)
├── public/
│   └── admin/
│       ├── login.php
│       ├── index.php
│       ├── edit.php
│       ├── register.php
│       └── attendance.php
└── ... other files
```

---

## Scripts Explained

In `package.json`, these npm scripts are available:

| Command | Purpose |
|---------|---------|
| `npm run dev` | Watch mode - auto-compile on changes |
| `npm run build` | Production build - minified output |
| `npm run watch` | Same as `dev` - continuous watching |

---

## Advantages of Local Build

✅ **Smaller CSS file** - Minified in production (from ~60KB to ~15KB)  
✅ **Better performance** - Fewer HTTP requests, smaller downloads  
✅ **Custom configuration** - Extend Tailwind colors, fonts, spacing  
✅ **Purged CSS** - Only includes classes you actually use  
✅ **No CDN dependency** - Works offline after building  
✅ **Browser compatibility** - Autoprefixer adds vendor prefixes  

---

## Custom Tailwind Configuration

Edit `tailwind.config.js` to:

### Add Custom Colors
```javascript
colors: {
  'brand': '#1a365d',
  'accent': '#e53e3e',
}
```

### Add Custom Fonts
```javascript
fontFamily: {
  'sans': ['Inter', 'sans-serif'],
  'mono': ['Fira Code', 'monospace'],
}
```

### Add Custom Spacing
```javascript
spacing: {
  '128': '32rem',
  '144': '36rem',
}
```

Then rebuild with `npm run build`.

---

## Troubleshooting

### Issue: `npm: command not found`
**Solution:** Install Node.js from https://nodejs.org/

### Issue: `output.css` is not being created
**Solution:** Make sure you ran `npm install` first

### Issue: Styles not showing up
**Solution:** 
1. Check that you changed the `<link>` tag to use `output.css`
2. Restart PHP server to clear cache
3. Check browser cache (Ctrl+Shift+Delete)

### Issue: Want to revert to CDN?
**Solution:** 
1. Remove the `<link rel="stylesheet" href="output.css">` line
2. Add back: `<script src="https://cdn.tailwindcss.com"></script>`
3. No need to run npm commands

---

## Production Deployment

When deploying to production:

1. **Build the CSS locally:**
   ```bash
   npm run build
   ```

2. **Upload only these files to server:**
   - All PHP files
   - `src/assets/css/output.css` (compiled CSS)
   - `src/assets/js/` (JavaScript files)
   - Do NOT upload `node_modules/`, `input.css`, or config files

3. **Ensure `output.css` is in the correct location:**
   ```
   src/assets/css/output.css
   ```

4. **All PHP files must reference:** 
   ```html
   <link rel="stylesheet" href="../../src/assets/css/output.css">
   ```

---

## Quick Start Summary

```bash
# 1. Install dependencies
npm install

# 2. Start development (watch mode)
npm run dev

# 3. Edit input.css or PHP files - CSS auto-rebuilds

# 4. When ready for production
npm run build

# 5. Deploy output.css to server
# (update PHP files to reference output.css)
```

---

## More Information

- **Tailwind CSS Docs:** https://tailwindcss.com/docs
- **PostCSS:** https://postcss.org/
- **Autoprefixer:** https://github.com/postcss/autoprefixer
