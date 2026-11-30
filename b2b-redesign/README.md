# NexTeck B2B — IndiaMART-Style Homepage Redesign

Is package me **NexTeck B2B** ke liye complete, production-ready **IndiaMART style** homepage UI redesign aur shared **"Post Requirement" Modal** system shamil hai.

---

## 📁 File Structure

```text
b2b-redesign/
├── index.html        # Complete semantic HTML5 home page (11 sections in exact order)
├── style.css         # Modern, responsive mobile-first CSS with CSS Variables (:root)
├── script.js         # Vanilla JS: Modal focus trap, hero slider, counters, inline validation & AJAX
├── submit.php        # Secure PHP backend lead handler (spam honeypot, rate limiting, JSON & email)
└── README.md         # Deployment and customization guide
```

---

## 🎨 Theme & Colors Customization

Sabhi colors `style.css` ke top par `:root` variables me define kiye gaye hain. Theme badalne ke liye sirf in variables ko change karein:

```css
/* style.css line 8-22 */
:root {
  /* Brand Primary Color (Blue) */
  --primary: #0B5ED7;
  --primary-hover: #094cb0;
  --primary-dark: #073884;
  --primary-light: #e8f1fd;

  /* Secondary (CTA Buttons & Highlights - Orange) */
  --secondary: #FF7A00;
  --secondary-hover: #e56e00;

  /* Trust & Success Color (Green) */
  --accent: #16A34A;

  /* Background & Typography */
  --bg-body: #F5F7FA;
  --text-main: #1F2937;
  --text-muted: #64748B;
}
```

---

## 🏢 Brand Name & Logo Customization

1. **Brand Name:**
   - `index.html` me `<span class="brand-name">NEXTECK <span>B2B</span></span>` ko apne brand name se replace karein.
   - Title tag aur meta descriptions update karein.
2. **Brand Logo:**
   - Default me CSS SVG icon badge use kiya gaya hai (`<div class="logo-badge"><i class="fa-solid fa-industry"></i></div>`).
   - Agar aapko apna image logo lagana ho:
     ```html
     <a href="index.html" class="brand-logo">
       <img src="images/my-logo.png" alt="My Brand Logo" style="height: 42px;">
     </a>
     ```

---

## 📩 Backend & Email Configuration (`submit.php`)

Leads submit hone par data automatically `storage/leads.json` me save hota hai aur admin ko HTML email notification bhejta hai.

1. **Email Address Badalne ke liye:**
   `submit.php` ke line 14 par apna email daalein:
   ```php
   $admin_notification_email = 'your-email@company.com';
   ```
2. **Rate Limiting & Spam Protection:**
   - Hidden honeypot field `website_url` spam bots ko automatically block karta hai.
   - IP-based rate limiter har IP se 10 minute me maximum 5 submissions allow karta hai.
3. **Database (MySQL) me save karna ho to:**
   `submit.php` ke end me PDO block comment kiya hua hai, bas credentials daalkar uncomment karein.

---

## 🚀 Hosting par Upload kaise karein

### Option A: cPanel Hosting
1. cPanel me login karein aur **File Manager** kholein.
2. `public_html/` (ya apne subdomain folder jaise `international/`) me jayein.
3. In sabhi files (`index.html`, `style.css`, `script.js`, `submit.php`) ko upload karein.
4. Make sure karein ki PHP version 7.4 ya 8.x ho.
5. `storage/` directory create ho sake iske liye permissions `755` hone chahiye.

### Option B: VPS (Ubuntu / Nginx / Apache)
1. Files ko `/var/www/html/` ya virtual host root me SCP/Git se pull karein:
   ```bash
   sudo chown -R www-data:www-data /var/www/html/
   sudo chmod -R 755 /var/www/html/
   ```
2. Nginx configuration me PHP-FPM fastcgi pass hona chahiye:
   ```nginx
   location ~ \.php$ {
       include snippets/fastcgi-php.conf;
       fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
   }
   ```

### Option C: Local Testing
Apne computer par bina kisi heavy server ke turant test karne ke liye:
```bash
cd b2b-redesign
php -S localhost:8000
```
Phir browser me kholein: `http://localhost:8000`

---

## 🔄 Live Laravel Website Integration

Aapki mojooda Laravel website (`http://international.nexteck.uk/`) ke liye yeh components pehle se update kar diye gaye hain:

1. **`resources/views/home/index.blade.php`**:
   - IndiaMART 3-column hero layout (Left category sidebar + Center interactive banner slider + Right "Post Your Requirement" card).
   - Real database categories (`$coreCategories`), featured products (`$featuredProducts`), top cities, aur verified suppliers ke dynamic loop ke saath integrated.
2. **`resources/views/partials/home-header.blade.php`**:
   - IndiaMART-style large sticky search bar (category dropdown + query input + search button).
   - Prominent "Post Requirement" button.
   - Horizontal category sub-navigation bar.
3. **`resources/views/partials/post-requirement-modal.blade.php`**:
   - Shared responsive modal with inline validation, 10-digit mobile verification, honeypot spam guard, loading spinner, and AJAX submit to `/quick-requirement`.
4. **`app/Http/Controllers/HomeController.php` & `routes/web.php`**:
   - Dedicated `Route::post('/quick-requirement')` endpoint to receive guest/buyer leads directly into database and `storage/app/leads/leads.json`.
