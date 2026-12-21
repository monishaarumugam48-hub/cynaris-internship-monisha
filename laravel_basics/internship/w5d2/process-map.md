# Business Process Map: Lead to Closure (EspoCRM)

## Purpose
How a sales enquiry becomes a closed deal in EspoCRM, which records exist at each step, and which API calls the system makes.

## 1. Process flow
```mermaid
flowchart LR
    A["Lead captured<br/>Status: New"] --> B["Assigned to a sales rep<br/>Status: Assigned"]
    B --> C["Qualifying: call or email<br/>Status: In Process"]
    C -->|Qualified| D{"Convert lead"}
    C -->|Not a fit| Z["Dead or Recycled"]
    D --> E["Account created"]
    D --> F["Contact created"]
    D --> G["Opportunity created<br/>Stage: Prospecting"]
    G --> H["Qualification"]
    H --> I["Proposal"]
    I --> J["Negotiation"]
    J -->|Agreed| K["Closed Won"]
    J -->|Lost| L["Closed Lost"]
```

## 2. What happens behind the screen (API view)
```mermaid
sequenceDiagram
    participant U as User
    participant S as EspoCRM front-end (SPA)
    participant A as REST API /api/v1
    participant D as Database
    U->>S: Change Opportunity stage to Negotiation
    S->>A: PUT /api/v1/Opportunity/{id}
    A->>A: Check login token and role (ACL)
    A->>D: Update the record
    D-->>A: OK
    A-->>S: 200 and the updated record as JSON
    S-->>U: Screen refreshes
```
Confirmed in the browser DevTools Network tab (see `api-inspection.md`).

## 3. Stage table
| Stage | Entity and field | Who acts | Activity | Exit rule | API call seen |
|---|---|---|---|---|---|
| Capture | Lead, status New | Marketing or website | None | Lead saved | `POST /Lead` |
| Assign | Lead, status Assigned | Sales manager | None | Owner set | `PUT /Lead/{id}` |
| Qualify | Lead, status In Process | Sales rep | Call | Decision: qualified or not | `POST /Call` |
| Convert | Lead becomes Account + Contact + Opportunity | Sales rep | None | Lead status Converted | PASTE-WHAT-YOU-SAW |
| Qualification | Opportunity, stage … | Sales rep | Meeting | Needs confirmed | `PUT /Opportunity/{id}` |
| Proposal | Opportunity, stage … | Sales rep | Task: send proposal | Proposal sent | `PUT /Opportunity/{id}` |
| Negotiation | Opportunity, stage … | Sales rep | Calls | Terms agreed or lost | `PUT /Opportunity/{id}` |
| Closure | Opportunity, Closed Won or Closed Lost | Sales rep | None | Deal closed | `PUT /Opportunity/{id}` |

## 4. Observations
- (3 or 4 real points from your run, for example: conversion created three records at once, the stage change sends only the changed field)

## 5. Improvements I would make
- (2 or 3 points, for example: automatic follow-up task when a stage changes, a required "lost reason" field, a dashboard of deals per stage)