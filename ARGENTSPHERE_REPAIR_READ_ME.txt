ARGENTSPHERE TICKETING WORKDESK — REPAIRED BUILD V36
Build date: August 6, 2026

MAIN REPAIRS
1. Replaced the dashboard and analytics Google Charts dependency with a bundled native SVG chart renderer.
   - Delivery Status Distribution now renders locally.
   - Ticket Volume Trend and Closure Feedback now render locally.
   - Empty data and rendering failures show clear fallback messages instead of blank cards.

2. Reorganized the left navigation into clear operational groups:
   - Overview
   - Ticketing: Delivery, Request, and Service workspaces
   - Operations: Action Center, Hub Operations, My Work, Recurring Tickets, SLA, Reports, Notifications
   - Collaboration: Team Chats and Team Directory
   - Records & Support: Records Center, Search, Archives, Help, Account
   - Administration: Users & Access, System Configuration, Security & Diagnostics

3. Added runtime protection and debugging support.
   - Central private PHP runtime/error guard
   - Request ID for fatal-error tracing
   - Private logs directory protected by .htaccess
   - Expanded System Debugger checks for release integrity, schema, chart assets, logs, uploads, PHP extensions, sessions, and security posture

4. Removed obsolete root migration scripts and replaced dead migration instructions with current database-health guidance.

5. Added defensive map loading.
   - Leaflet map pages now show a safe warning if the external map library is unavailable.
   - Ticket details and workflow actions remain usable even when the map cannot load.

6. Fixed the dashboard branch/department activity percentage calculation so the total is based on the full visible report set, not only the chart status subset.

DEPLOYMENT STEPS
1. Back up the current ArgentSphere files and MySQL database before replacing anything.
2. Upload the contents of the argentsphere folder to the application directory.
3. Keep production database credentials in environment variables or config/database.php. Do not upload config/database.local.php.
4. Confirm these directories are writable by PHP: logs, uploads/tickets, uploads/work_tickets, uploads/chat, uploads/profile_pictures.
5. Confirm Apache honors .htaccess. The package blocks config, includes, uploads, logs, and LOCAL_SETUP from direct web access.
6. Sign in as a full MIS Administrator and open Administration > Security & Diagnostics > System Debugger.
7. Resolve every Critical finding before opening the system to users.
8. Hard-refresh the browser. For installed PWA copies, close/reopen the app so service-worker cache v37 replaces the old cached assets.

DATABASE SAFETY
- LOCAL_SETUP/base_database.sql is the bundled current database baseline and is intended for a new/empty local database or controlled recovery.
- Do not import it over a live database without a verified backup and a database administrator review because it can contain full schema and baseline data.
- The System Debugger detects missing tables and required columns but intentionally does not alter a live production database automatically.

VALIDATION INCLUDED IN THIS BUILD
- Every PHP file passed php -l.
- First-party JavaScript and the service worker passed Node syntax checks.
- Literal PHP include/require targets were checked.
- Static internal page, script, form, and stylesheet references were checked.
- Service-worker cache assets were checked.
- No Google Charts runtime references remain.
- No migrate_v*.php script remains in the public root.

IMPORTANT LIVE VALIDATION
A complete live guarantee requires the real MySQL database, web-server configuration, SMTP settings, user roles, uploads permissions, and authenticated workflows. Run the System Debugger and complete role-based acceptance testing on the target server after deployment.
