# Security review

Date: 2026-11-28

## Findings and remediation

| Severity | Finding | Status |
|---|---|---|
| High | The local `.env` uses development settings, including debug mode and an HTTP localhost URL. Reusing it in production could expose diagnostic details and generate incorrect insecure URLs. | Production debug is forced off when `APP_ENV=production`; session cookies default to secure in production. A safe example file has been restored. The local `.env` was left unchanged. |
| Advisory | `composer audit` reported 20 advisories across Laravel, League CSV, and Symfony packages in the locked dependencies. | Updated affected dependencies and their compatible transitive dependencies in `composer.lock`; see the verification section for the post-update audit result. |

Composer advisory IDs from the initial audit:

- `laravel/framework`: PKSA-yxbx-3c9s-cjt9 (CVE-2026-128083)
- `league/csv`: PKSA-kwst-yd6p-pksp
- `symfony/html-sanitizer`: PKSA-8dv1-1nwm-344v, PKSA-wwnc-rwy3-v11m, PKSA-4z5q-y2w8-bwqq, PKSA-n87g-t5cn-m1yq
- `symfony/http-foundation`: PKSA-nxjs-s6hn-vb6m, PKSA-7b9s-mkdg-qfhs, PKSA-qgp8-6q73-5w6n, PKSA-mfk7-7n9q-vfyt, PKSA-24ph-xkrh-y79j
- `symfony/http-kernel`: PKSA-k1tg-4k6j-w4xf, PKSA-3gxv-7xhq-mgmz
- `symfony/mailer`: PKSA-vqxj-j8fm-1q3k, PKSA-9r8k-3vgs-8f3v
- `symfony/mime`: PKSA-wtxr-p26d-nn42
- `symfony/routing`: PKSA-pbtx-4qgh-mmkh, PKSA-2vy6-qchn-f13r, PKSA-y8c5-1b7f-r1gj
- `symfony/yaml`: PKSA-nktx-f1n1-b4yd

## Verification

- Laravel tests: 88 passed, 636 assertions.
- Laravel Pint: passed.
- Production configuration check with `APP_ENV=production` and `APP_DEBUG=true`: `app.debug=false`, `session.secure=true`.
- Frontend production build: passed. Vite reported a non-blocking model 3D chunk larger than 500 kB.
- `npm audit --omit=dev`: 0 vulnerabilities.
- `composer audit`: passed; no security advisories remain.
- `composer validate --no-check-publish`: passed.

## Deployment checklist

- Configure production runtime variables outside the repository: `APP_ENV=production`, `APP_DEBUG=false`, and the actual HTTPS `APP_URL`.
- Keep the local `.env` out of deployment and source control.
- Enforce HTTPS and HSTS at the web server or load balancer.
- Verify that the Filament administrator allowlist contains only authorized addresses.
- Back up the database before applying migrations.
