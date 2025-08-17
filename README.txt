# Sayid Omar Portfolio (SO/EN + CV + WhatsApp + Contact Backend)

## How to use
1. Upload all files to your hosting (or open `index.html` locally).
2. For the **CV button**, the PDF is generated in the browser using jsPDF.
3. For the **contact form**:
   - If on shared hosting with `mail()` enabled, open `contact.php` and set `$MAIL_ENABLED = true` and `$TO_EMAIL` to your address.
   - Messages are also saved to `messages.json` by default.

## Customization
- Phone number for WhatsApp appears in `index.html` (search for `wa.me/252611234567`).
- Texts are translated with a small i18n dictionary. Use the `data-i18n` keys to add more.
- Primary colors come from Tailwind utilities + `style.css`.
