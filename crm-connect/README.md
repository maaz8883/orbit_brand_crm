# CRM Connect — website form leads → Staffshaw CRM

Drop-in for every brand website. Copy one folder, add two lines and two settings.
The site's own emails keep working exactly as before; this only adds a copy of each lead to the CRM.

## What it does

- Every page view: remembers where the visitor came from (Google/Bing ad click ids, `utm_*`,
  outside referrer, landing page) — together with the site's own first/last-touch tracking.
- When a lead form is submitted and the site redirects to the thank-you page, it sends the lead to
  the CRM: name, email, phone, company, service, budget, message, every other answer, and the
  tracking. The CRM works out the channel (**PPC, SMM, SEO**, email, referral, direct) and the campaign,
  sets the brand and its team, and the CompanyOS Sales agent drafts the first reply.
- Same email on the same brand within 30 days → added as a note on the existing lead, not a new lead.
- If the CRM can't be reached, the lead waits in `crm-connect/storage/queue.jsonl` and is sent with
  the next successful submission. The visitor never sees an error.

## Add it to a brand site (5 minutes)

1. **Get the brand's key** — on the CRM server:
   ```
   php artisan brand:lead-key --list      # find the brand id
   php artisan brand:lead-key 1           # prints CRM_LEAD_KEY=blk_... (shown once)
   ```
2. **Copy** this `crm-connect/` folder into the site root (next to `index.php`).
3. **Add to the site's `.env`**:
   ```
   CRM_LEAD_URL=https://crm.staffshaw.com/api/v1/intake/lead
   CRM_LEAD_KEY=blk_...
   ```
4. **Add two lines** at the top of the file that handles form POSTs (on these PHP brand sites that is
   `inc/form.php`), after the session has started:
   ```php
   require_once __DIR__ . '/../crm-connect/crm-connect.php';
   crm_connect_boot();
   ```
   The file must run on every page (it records the first visit), not only on POST.
5. Submit a test form and check the lead in the CRM (Leads), with its channel.

### Optional settings (`.env`)

| Setting | Default | Meaning |
|---|---|---|
| `CRM_LEAD_FORMS` | `cta1,cta2,cta3,cta4,cta5,contact` | POST field that marks a lead form (the submit button's `name`) |
| `CRM_LEAD_SUCCESS` | `thankyou` | Text in the redirect URL after a successful submission |
| `CRM_LEAD_ENABLED` | `true` | `false` switches sending off |
| `CRM_LEAD_HONEYPOT` | `website_url` | Hidden anti-spam field; if a bot fills it, the CRM discards the lead |
| `CRM_LEAD_SKIP_FIELDS` | – | Comma-separated POST fields not to copy into the CRM notes |

### A site whose form handler doesn't redirect

Call it yourself after the form is handled:
```php
crm_connect_send_lead('contact', $_POST);
```

## Field names it understands

| CRM | Site field names |
|---|---|
| name | `name`, `full_name`, `fullname`, `contact_pname`, `person_name`, `your_name`, or `first_name` + `last_name` |
| email | `email`, `person_email`, `clients_email`, `your_email` |
| phone | `phone`, `person_phone`, `number`, `tel`, `phone_number` |
| company | `company`, `company_name`, `business_name` |
| service | `service`, `services` |
| budget | `budget` |
| message | `message`, `comments`, `msg`, `description` |

Any other field (genre, manuscript status, timeline…) goes into the lead's notes with its label.

## Privacy

`crm-connect/` and `crm-connect/storage/` are closed to the web by `.htaccess`. The queue and log
hold visitors' details; they are git-ignored and deleted as leads are delivered.
