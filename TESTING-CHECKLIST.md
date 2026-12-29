# Well Sports: local testing checklist

Branch: `client-changes` (created from `feature/final-release`; `main` was 30 commits behind). Nothing is committed yet.

## 1. Start the site

The local database, `.env` and dependencies are already set up.

```
php artisan serve --port=8123
```

- Site: http://127.0.0.1:8123
- Admin: http://127.0.0.1:8123/admin (create a local login with `php artisan admin:create`)
- Automated tests: `php artisan test` (75 pass, 1 known failure, see section 4)
- After editing CSS or JS: `npm run build`

Test each item on desktop and on mobile (browser dev tools, width 375). Hard refresh (Ctrl+F5) first.

## 2. Checklist

### 1. Email
- [ ] business@wellsports.co.uk is in the top red bar and the footer on Home, Collection, Our Story, Request a Sample, Design Your Kit and a product page
- [ ] Clicking it opens your mail app
- [ ] info@wellsports.co.uk is still in the footer
- [ ] On mobile the red bar shows two lines: tagline, then email and phone

### 2. Sticky red bar
- [ ] Scroll down on Home and `/request-a-sample`: red bar and white header both stay

### 3. Club Vote
- [ ] `/design-your-kit` has only "Design Yourself" and "Request Designs", with no Club Vote section
- [ ] Both tabs open and work

### 4. Our Story
- [ ] Navbar "Our Story" opens `/our-story` with the client's text in full and two factory photos

### 5. Products and tank top
- [ ] `/products/tank-top` shows "Tank Top" with a tank top photo, price still from £5.95
- [ ] The old address `/products/running-vest` redirects to it

### 6. Homepage banner
- [ ] 3 slides; slide 2 unchanged; slides 1 and 3 show products. On a phone the products sit under the text
- [ ] Tabs, progress bars and auto-advance work

### 7. Kit builder
- [ ] No £ or $ anywhere in the builder
- [ ] Kit step offers Jersey, Shorts and Socks (pick one, two or all three), that sport's uniform, and the training and teamwear products: 19 products in total
- [ ] Logos step has crest and sponsor uploads only
- [ ] Playing kit step has colours, player names and shirt numbers only
- [ ] Submit a request: "Request received" appears, and it shows in Admin under kit requests

### 8. Request a Sample uploads
- [ ] Attach a jpg, pdf, png and one other format (for example .docx or .zip) together, then submit
- [ ] "Thank you" message appears
- [ ] Admin, Inquiries, open the enquiry: every file is listed with its original name and downloads
- Note: `php artisan serve` caps one submission at 20 files and 40 MB. The form warns when you exceed it.

### 9. Product arrows
- [ ] `/products/soccer-uniform`: arrows go forward and back and wrap round at the ends
- [ ] Thumbnails still work and the selected one follows the arrows
- [ ] Arrows do not cover the product

### 10. WhatsApp
- [ ] Green button opens a chat card (brand header, greeting, "Chat with us" button)
- [ ] "Chat with us" opens WhatsApp for +44 7888 631022
- [ ] Clicking elsewhere (or Escape) closes it

### 11. Factory gallery
- [ ] Home "Inside Well Sports" (near the bottom) and `/inside-well-sports` both show the 7 factory photos

### Other pages
- [ ] Home, Collection, Size Guide, Inside Well Sports, Products and FAQ load with nothing broken

## 3. Going live

1. Back up the live database and `storage/`.
2. Deploy the files, including `public/build` and `public/.user.ini`.
3. Run `php artisan migrate --force` (switches the builder to Jersey/Shorts/Socks and renames the vest).
4. Run `php artisan optimize:clear`.
5. Check that `storage/app/private` is writable.
6. Upload more than 20 files once on live, to confirm the host applies `.user.ini`.
7. Do not commit `Factory View PiCs.rar`; the web-sized photos are in `public/images/factory/`.

## 4. Open points

- **17 products:** the client said 17, the project has 19, so all 19 are in the builder. When the client names the two to drop, switch them off in Admin, Kit builder, Kit options.
- **Singlet and Tank Top** are now very similar. Confirm the client wants both.
- **info@:** confirm whether it stays. Enquiry notifications still go to info@.
- **Customisation options:** client to confirm the final list (now colours, logos, player names, shirt numbers).
- **Shipping charges** on the sample form show `$` on a UK site. Not changed.
- **Known test failure:** `blog posts publish schedule and show in menu`. It failed before these changes: the header has no Blog link.
