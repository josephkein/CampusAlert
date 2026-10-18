# CampusAlert development status

**Reviewed:** October 11, 2026  
**Basis:** Current repository files. This is a code review snapshot, not a completed end-to-end test.

## Where the project is now

CampusAlert is at the **working prototype / early MVP** stage. The public incident reporting and tracking paths have been started, and login separates admin and responder users. The response workflow, dashboards, and several reliability details still need to be built before the system is ready for real use.

The current [README.md](README.md) is Laravel's starter README. It does not yet describe CampusAlert's requirements, milestones, or setup, so this status is based on the application code and pages rather than a project roadmap in the README.

## What is already in place

- A public landing page with report and tracking modals, location selection, a Leaflet map pin, and photo input.
- Models and migrations for reporters, incidents, incident types, locations, and incident status logs.
- Incident submission that saves an incident, generates a reference code, and inserts an initial `reported` status log.
- A JSON tracking lookup by reference code and a separate tracking result page.
- Admin and responder login, role middleware, protected dashboard routes, and seed data for users and locations.

## Next steps, in order

1. **Make reporting reliable and give the reporter the reference code.** Align `IncidentRequest` with the actual form: validate incident type, require either a selected location or a valid map pin, and make photo requirements consistent between JavaScript, validation, and the database. Return the generated reference code in the submission response and display it after success. Avoid creating a new incident type row for every report with the same type. Save the related records as one transaction so a partial failure does not leave orphaned data.

2. **Finish the tracking result page.** Replace the remaining fixed timeline times and messages with actual status-log records. Show the correct time for each status, handle `invalid` and `cancelled`, and handle an incident with no logs safely. When a reporter pins the map instead of choosing a location, show a pinned-location label and coordinates or a map link; `location_id` can be null, so direct `$incident->location->name` access can fail.

3. **Build the responder workflow.** Replace the responder dashboard placeholder with an incident list and details page. Add authorized actions to accept, respond to, resolve, or mark an incident invalid, and insert a status-log row for every change. Decide whether status logs should record the acting user: the model has a `user()` relationship, but the current status-log migration has no `user_id` column.

4. **Build the admin workflow.** Replace the admin dashboard placeholder with the controls the project needs, such as viewing incidents, managing responders, and reviewing status history. Keep authorization in routes/controllers as well as in the navigation.

5. **Correct map precision and data handling.** Incident latitude and longitude currently use `decimal(10, 2)`, which is too coarse for a campus map pin. Use a new migration to increase precision if the table already exists. Decide how uploaded photos and the database will persist after deployment. Review what a person with a reference code can see on the public tracking page.

6. **Add focused tests and document setup.** Test a successful report, validation failures, selected versus pinned locations, tracking with valid/invalid codes, each status transition, and admin/responder access rules. Replace the starter README with CampusAlert's purpose, local setup, migrations/seeders, demo credentials policy, and deployment requirements.

## Suggested next work session

Start with **step 1**: make one complete report submission return a visible reference code, then use that exact code to open a tracking page showing the correct incident. That gives you a dependable base for the responder and admin features.
