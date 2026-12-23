
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080d0c">
    <meta name="description" content="DND BUILD AI - Construction Management API">
    <title>DND BUILD AI | API</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00bfa5;
            --secondary: #00e5c3;
            --background: #080d0c;
            --surface: #101917;
            --text: #ffffff;
            --muted: #8b9a96;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: Inter, Arial, sans-serif;
            overflow: hidden;
        }

        section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Background effects */
        section::before,
        section::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.12;
            pointer-events: none;
        }

        section::before {
            background: var(--primary);
            top: -180px;
            left: -150px;
        }

        section::after {
            background: #007d6c;
            bottom: -200px;
            right: -150px;
        }

        .container {
            width: 100%;
            max-width: 700px;
            text-align: center;
            position: relative;
            z-index: 1;
            animation: fadeIn 1s ease forwards;
        }

        .logo {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 5px;
            color: var(--primary);
            margin-bottom: 35px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 16px;
            border: 1px solid rgba(0, 191, 165, 0.2);
            background: rgba(0, 191, 165, 0.07);
            border-radius: 30px;
            color: var(--secondary);
            font-size: 12px;
            margin-bottom: 30px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: var(--secondary);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--secondary);
        }

        h1 {
            font-size: clamp(38px, 8vw, 68px);
            font-weight: 800;
            letter-spacing: -3px;
            line-height: 1.1;
            margin-bottom: 15px;
        }

        h1 span {
            color: var(--primary);
        }

        .subtitle {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
            max-width: 480px;
            margin: 0 auto 35px;
        }

        .api-card {
            display: inline-flex;
            flex-direction: column;
            gap: 12px;
            min-width: 260px;
            padding: 20px 30px;
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 12px;
        }

        .api-label {
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .api-name {
            color: var(--secondary);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        body.docs-open {
            overflow-y: auto;
        }

        body.docs-open section {
            align-items: flex-start;
            overflow: visible;
        }

        .container.expanded {
            max-width: 980px;
        }

        .discover-button {
            margin-top: 28px;
            padding: 14px 28px;
            border: 1px solid var(--primary);
            border-radius: 30px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #04100e;
            font: inherit;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .discover-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px var(--primary);
        }

        .discover-button:focus-visible {
            outline: 2px solid var(--secondary);
            outline-offset: 4px;
        }

        .docs-panel {
            width: 100%;
            max-width: 980px;
            max-height: 70vh;
            margin: 24px auto 0;
            overflow-y: auto;
            padding: 24px;
            text-align: left;
            background: rgba(15, 24, 22, 0.95);
            border: 1px solid var(--primary);
            border-radius: 14px;
            box-shadow: 0 22px 70px rgba(0, 0, 0, 0.4);
            scrollbar-color: var(--primary) transparent;
        }

        .docs-panel[hidden] {
            display: none;
        }

        .docs-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
        }

        .docs-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .docs-hint {
            color: var(--muted);
            font-size: 12px;
        }

        .docs-group {
            margin-bottom: 24px;
        }

        .docs-group h2 {
            color: var(--secondary);
            font-size: 14px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .route-list {
            display: grid;
            gap: 10px;
        }

        .route-item {
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 10px;
            background: rgba(15, 24, 22, 0.75);
        }

        .route-line {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .method {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 74px;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .method.get {
            background: rgba(20, 180, 150, 0.18);
            color: var(--secondary);
        }

        .method.post {
            background: rgba(80, 150, 255, 0.18);
            color: #9cc8ff;
        }

        .method.put {
            background: rgba(255, 180, 80, 0.18);
            color: #ffd58a;
        }

        .method.delete {
            background: rgba(255, 90, 110, 0.18);
            color: #ff9aa8;
        }

        .route-path {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 13px;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .auth-badge {
            padding: 4px 9px;
            border: 1px solid var(--primary);
            border-radius: 20px;
            color: var(--secondary);
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .route-note {
            margin-top: 8px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        pre.sample {
            margin: 10px 0 0;
            padding: 12px;
            overflow-x: auto;
            border-radius: 8px;
            background: #080d0c;
            color: #c9f7ec;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            line-height: 1.5;
            text-align: left;
        }

        footer {
            position: absolute;
            bottom: 25px;
            left: 0;
            width: 100%;
            text-align: center;
            color: #58635f;
            font-size: 11px;
            letter-spacing: 1px;
            z-index: 2;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 11px;
            }

            .subtitle {
                font-size: 13px;
            }

            h1 {
                letter-spacing: -2px;
            }

            .docs-panel {
                max-height: 78vh;
                padding: 18px;
            }

            .docs-title {
                font-size: 16px;
            }

            .route-path {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <section>
        <main class="container">

            <div class="logo">DND CONSTRUCTION</div>

            {{-- <div class="status">
                <span class="status-dot"></span>
                API SERVER
            </div> --}}

            <h1>DND BUILD <span>AI</span></h1>

            <p class="subtitle">
                Powering smarter construction management through
                intelligent technology, automation, and AI-assisted solutions.
            </p>

            {{-- <div class="api-card">
                <span class="api-label">Application Interface</span>
                <span class="api-name">DND BUILD AI API</span>
            </div> --}}

            <button type="button" class="discover-button" id="discoverButton" aria-expanded="false" aria-controls="discoverPanel">
                Discover API
            </button>

            <div class="docs-panel" id="discoverPanel" hidden>
                <div class="docs-header">
                    <div class="docs-title">Available Routes</div>
                    <div class="docs-hint">Base URL: /api</div>
                </div>

                <div class="docs-group">
                    <h2>Auth</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/register</span>
                                <span class="auth-badge">Public</span>
                            </div>
                            <div class="route-note">Create a client account.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "first_name": "Juan",
  "last_name": "Dela Cruz",
  "email": "juan@example.com",
  "password": "Password123!",
  "password_confirmation": "Password123!",
  "contact_number": "09171234589",
  "role": "client"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Registration successful.",
  "data": {
    "user_id": 1,
    "first_name": "Juan",
    "last_name": "Dela Cruz",
    "email": "juan@example.com",
    "role": "client",
    "contact_number": "09171234589",
    "date_created": "2025-01-15T00:00:00.000000Z"
  },
  "token": "1|dndbuildaiapp_exampleTokenValue"
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/login</span>
                                <span class="auth-badge">Public</span>
                            </div>
                            <div class="route-note">Authenticate and receive a token.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "email": "juan@example.com",
  "password": "Password123!"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Login successful.",
  "data": {
    "user_id": 1,
    "first_name": "Juan",
    "last_name": "Dela Cruz",
    "email": "juan@example.com",
    "role": "client",
    "contact_number": "09171234589",
    "date_created": "2025-01-15T00:00:00.000000Z"
  },
  "token": "2|dndbuildaiapp_exampleTokenValue"
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/logout</span>
                                <span class="auth-badge">Protected</span>
                            </div>
                            <div class="route-note">Revoke the current token. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "message": "Logout successful."
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/user</span>
                                <span class="auth-badge">Protected</span>
                            </div>
                            <div class="route-note">Get the authenticated user. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "user": {
    "user_id": 1,
    "first_name": "Juan",
    "last_name": "Dela Cruz",
    "email": "juan@example.com",
    "role": "client",
    "contact_number": "09171234589",
    "date_created": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Inquiry</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/inquiry</span>
                            </div>
                            <div class="route-note">Create an inquiry.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "user_id": 1,
  "project_type": "Kitchen Renovation",
  "description": "Need full kitchen remodel with cabinets and tiles.",
  "preferred_location": "Cebu City",
  "room_photo_path": "/storage/inquiries/kitchen-1.jpg",
  "status": "Pending",
  "room_height": 2.80,
  "room_width": 4.50
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Inquiry Submitted",
  "data": {
    "inquiry_id": 1,
    "user_id": 1,
    "project_type": "Kitchen Renovation",
    "description": "Need full kitchen remodel with cabinets and tiles.",
    "preferred_location": "Cebu City",
    "room_photo_path": "/storage/inquiries/kitchen-1.jpg",
    "status": "Pending",
    "room_height": "2.80",
    "room_width": "4.50",
    "date_submitted": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/inquiry/{user_id}</span>
                            </div>
                            <div class="route-note">Get inquiries by user. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": [
    {
      "inquiry_id": 1,
      "user_id": 1,
      "project_type": "Kitchen Renovation",
      "description": "Need full kitchen remodel with cabinets and tiles.",
      "preferred_location": "Cebu City",
      "room_photo_path": "/storage/inquiries/kitchen-1.jpg",
      "status": "Pending",
      "room_height": "2.80",
      "room_width": "4.50",
      "date_submitted": "2025-01-15T00:00:00.000000Z"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/inquiry/update</span>
                            </div>
                            <div class="route-note">Update an inquiry.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "project_type": "Kitchen Renovation",
  "description": "Updated scope: include island counter.",
  "preferred_location": "Mandaue City",
  "room_photo_path": "/storage/inquiries/kitchen-1-updated.jpg",
  "status": "Approved",
  "room_height": 2.80,
  "room_width": 4.75
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 404,
  "message": "Inquiry updated.",
  "data": {
    "inquiry_id": 1,
    "user_id": 1,
    "project_type": "Kitchen Renovation",
    "description": "Updated scope: include island counter.",
    "preferred_location": "Mandaue City",
    "room_photo_path": "/storage/inquiries/kitchen-1-updated.jpg",
    "status": "Approved",
    "room_height": "2.80",
    "room_width": "4.75",
    "date_submitted": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/inquiry/{inquiry_id}</span>
                            </div>
                            <div class="route-note">Delete an inquiry. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Inquiry with ID: 1 is deleted.",
  "data": {
    "inquiry_id": 1,
    "user_id": 1,
    "project_type": "Kitchen Renovation",
    "description": "Updated scope: include island counter.",
    "preferred_location": "Mandaue City",
    "room_photo_path": "/storage/inquiries/kitchen-1-updated.jpg",
    "status": "Approved",
    "room_height": "2.80",
    "room_width": "4.75",
    "date_submitted": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Suppliers</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/supplier</span>
                            </div>
                            <div class="route-note">Create a supplier.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "supplier_name": "ABC Hardware Supply",
  "contact_number": "09181112222",
  "address": "123 National Highway, Cebu City"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Supplier added.",
  "data": {
    "supplier_id": 1,
    "supplier_name": "ABC Hardware Supply",
    "contact_number": "09181112222",
    "address": "123 National Highway, Cebu City",
    "date_added": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/supplier</span>
                            </div>
                            <div class="route-note">Get suppliers. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": [
    {
      "supplier_id": 1,
      "supplier_name": "ABC Hardware Supply",
      "contact_number": "09181112222",
      "address": "123 National Highway, Cebu City",
      "date_added": "2025-01-15T00:00:00.000000Z"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/supplier/update</span>
                            </div>
                            <div class="route-note">Update a supplier.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "supplier_name": "ABC Hardware Supply",
  "contact_number": "09181113333",
  "address": "789 National Highway, Cebu City"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Supplier info updated.",
  "data": {
    "supplier_id": 1,
    "supplier_name": "ABC Hardware Supply",
    "contact_number": "09181113333",
    "address": "789 National Highway, Cebu City",
    "date_added": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/supplier/{supplier_id}</span>
                            </div>
                            <div class="route-note">Delete a supplier. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Supplier deleted.",
  "data": {
    "supplier_id": 1,
    "supplier_name": "ABC Hardware Supply",
    "contact_number": "09181113333",
    "address": "789 National Highway, Cebu City",
    "date_added": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Materials</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/material</span>
                            </div>
                            <div class="route-note">Create a material.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "supplier_id": 1,
  "material_name": "Portland Cement 40kg",
  "category": "Cement",
  "description": "Type I Portland cement",
  "specification": "40kg bag",
  "unit": "bag",
  "unit_price": 250.50,
  "availability": "Available"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Material added.",
  "data": {
    "material_id": 1,
    "supplier_id": 1,
    "material_name": "Portland Cement 40kg",
    "category": "Cement",
    "description": "Type I Portland cement",
    "specification": "40kg bag",
    "unit": "bag",
    "unit_price": "250.50",
    "availability": "Available",
    "date_updated": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/material/{supplier_id}</span>
                            </div>
                            <div class="route-note">Get materials by supplier. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": [
    {
      "material_id": 1,
      "supplier_id": 1,
      "material_name": "Portland Cement 40kg",
      "category": "Cement",
      "description": "Type I Portland cement",
      "specification": "40kg bag",
      "unit": "bag",
      "unit_price": "250.50",
      "availability": "Available",
      "date_updated": "2025-01-15T00:00:00.000000Z"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/material/update</span>
                            </div>
                            <div class="route-note">Update a material.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "supplier_id": 1,
  "material_name": "Portland Cement 40kg",
  "category": "Cement",
  "description": "Updated specification",
  "specification": "40kg bag",
  "unit": "bag",
  "unit_price": 275.00,
  "availability": "Limited"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 404,
  "message": "Material updated.",
  "data": {
    "material_id": 1,
    "supplier_id": 1,
    "material_name": "Portland Cement 40kg",
    "category": "Cement",
    "description": "Updated specification",
    "specification": "40kg bag",
    "unit": "bag",
    "unit_price": "275.00",
    "availability": "Limited",
    "date_updated": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/material/{material_id}</span>
                            </div>
                            <div class="route-note">Delete a material. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Material added.",
  "data": {
    "material_id": 1,
    "supplier_id": 1,
    "material_name": "Portland Cement 40kg",
    "category": "Cement",
    "description": "Updated specification",
    "specification": "40kg bag",
    "unit": "bag",
    "unit_price": "275.00",
    "availability": "Limited",
    "date_updated": "2025-01-15T00:00:00.000000Z"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Estimates</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/estimate</span>
                            </div>
                            <div class="route-note">Create an estimate.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "project_id": 1,
  "materials_list": "[{\"material_id\":1,\"name\":\"Portland Cement 40kg\",\"qty\":20,\"unit_price\":250.5}]",
  "estimated_cost": 5250.00
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimate created successfully.",
  "data": {
    "estimate_id": 1,
    "project_id": 1,
    "materials_list": "[{\"material_id\":1,\"name\":\"Portland Cement 40kg\",\"qty\":20,\"unit_price\":250.5}]",
    "estimated_cost": "5250.00",
    "date_generated": "2025-01-16T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/estimate/{project_id}</span>
                            </div>
                            <div class="route-note">Get estimates by project. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimates retrieved successfully.",
  "data": [
    {
      "estimate_id": 1,
      "project_id": 1,
      "materials_list": "[{\"material_id\":1,\"name\":\"Portland Cement 40kg\",\"qty\":20,\"unit_price\":250.5}]",
      "estimated_cost": "5250.00",
      "date_generated": "2025-01-16T00:00:00.000000Z"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/estimate/update</span>
                            </div>
                            <div class="route-note">Update an estimate.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "materials_list": "[{\"material_id\":1,\"name\":\"Portland Cement 40kg\",\"qty\":25,\"unit_price\":275.0}]",
  "estimated_cost": 5750.00
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimate updated successfully.",
  "data": {
    "estimate_id": 1,
    "project_id": 1,
    "materials_list": "[{\"material_id\":1,\"name\":\"Portland Cement 40kg\",\"qty\":25,\"unit_price\":275.0}]",
    "estimated_cost": "5750.00",
    "date_generated": "2025-01-16T00:00:00.000000Z"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/estimate/{estimate_id}</span>
                            </div>
                            <div class="route-note">Delete an estimate. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimate deleted successfully."
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Projects</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/project</span>
                            </div>
                            <div class="route-note">Create a project.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "inquiry_id": 1,
  "details": "Kitchen renovation project approved from inquiry one.",
  "visualization_path": "/storage/projects/kitchen-viz.png",
  "project_status": "Ongoing",
  "date_started": "2025-01-15"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Project created successfully.",
  "data": {
    "project_id": 1,
    "inquiry_id": 1,
    "details": "Kitchen renovation project approved from inquiry one.",
    "visualization_path": "/storage/projects/kitchen-viz.png",
    "project_status": "Ongoing",
    "date_started": "2025-01-15"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/project/{user_id}</span>
                            </div>
                            <div class="route-note">Get projects by user. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": [
    {
      "project_id": 1,
      "inquiry_id": 1,
      "details": "Kitchen renovation project approved from inquiry one.",
      "visualization_path": "/storage/projects/kitchen-viz.png",
      "project_status": "Ongoing",
      "date_started": "2025-01-15"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/project/update</span>
                            </div>
                            <div class="route-note">Update a project.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "details": "Kitchen renovation project - phase two.",
  "visualization_path": "/storage/projects/kitchen-viz-v2.png",
  "project_status": "Completed",
  "date_started": "2025-01-15"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Project info updated.",
  "data": {
    "project_id": 1,
    "inquiry_id": 1,
    "details": "Kitchen renovation project - phase two.",
    "visualization_path": "/storage/projects/kitchen-viz-v2.png",
    "project_status": "Completed",
    "date_started": "2025-01-15"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/project/{project_id}</span>
                            </div>
                            <div class="route-note">Delete a project. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Supplier deleted.",
  "data": {
    "project_id": 1,
    "inquiry_id": 1,
    "details": "Kitchen renovation project - phase two.",
    "visualization_path": "/storage/projects/kitchen-viz-v2.png",
    "project_status": "Completed",
    "date_started": "2025-01-15"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Quotations</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/quotation</span>
                            </div>
                            <div class="route-note">Create a quotation.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "project_id": 1,
  "quotation_number": "QT-2025-001",
  "estimate_id": 1,
  "labor_cost": 15000.00,
  "material_cost": 5250.00,
  "other_charges": "500.00",
  "total_amount": 20750.00,
  "status": "Pending"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Quotation created.",
  "data": []
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/quotation/{project_id}</span>
                            </div>
                            <div class="route-note">Get quotations by project. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": [
    {
      "quotation_id": 1,
      "project_id": 1,
      "quotation_number": "QT-2025-001",
      "estimate_id": 1,
      "labor_cost": "15000.00",
      "material_cost": "5250.00",
      "other_charges": "500.00",
      "total_amount": "20750.00",
      "status": "Pending",
      "date_issued": "2025-01-16"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/quotation/update</span>
                            </div>
                            <div class="route-note">Update a quotation.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "project_id": 1,
  "quotation_number": "QT-2025-001",
  "estimate_id": 1,
  "labor_cost": 16000.00,
  "material_cost": 5750.00,
  "other_charges": "500.00",
  "total_amount": 22250.00,
  "status": "Accepted"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": {
    "quotation_id": 1,
    "project_id": 1,
    "quotation_number": "QT-2025-001",
    "estimate_id": 1,
    "labor_cost": "16000.00",
    "material_cost": "5750.00",
    "other_charges": "500.00",
    "total_amount": "22250.00",
    "status": "Accepted",
    "date_issued": "2025-01-16"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/quotation/{quotation_id}</span>
                            </div>
                            <div class="route-note">Delete a quotation. No request body. No response body on success.</div>
                            <div class="route-note">Sample error response:</div>
                            <pre class="sample"><code>{
  "status": 404,
  "message": "Record not found.",
  "data": []
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Contracts</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/contract</span>
                            </div>
                            <div class="route-note">Create a contract.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "quotation_id": 1,
  "contract_terms": "Full kitchen renovation per approved quotation, 60-day completion.",
  "contract_status": "Draft",
  "date_signed": "2025-01-20"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Contract created successfully.",
  "data": {
    "contract_id": 1,
    "quotation_id": 1,
    "contract_terms": "Full kitchen renovation per approved quotation, 60-day completion.",
    "contract_status": "Draft",
    "date_signed": "2025-01-20"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/contract/{quotation_id}</span>
                            </div>
                            <div class="route-note">Get contracts by quotation. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimate created successfully.",
  "data": [
    {
      "contract_id": 1,
      "quotation_id": 1,
      "contract_terms": "Full kitchen renovation per approved quotation, 60-day completion.",
      "contract_status": "Draft",
      "date_signed": "2025-01-20"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/contract/update</span>
                            </div>
                            <div class="route-note">Update a contract.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "quotation_id": 1,
  "contract_terms": "Full kitchen renovation per revised quotation, 75-day completion.",
  "contract_status": "Active",
  "date_signed": "2025-01-22"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimate created successfully.",
  "data": {
    "contract_id": 1,
    "quotation_id": 1,
    "contract_terms": "Full kitchen renovation per revised quotation, 75-day completion.",
    "contract_status": "Active",
    "date_signed": "2025-01-22"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/contract/{contract_id}</span>
                            </div>
                            <div class="route-note">Delete a contract. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Estimate created successfully.",
  "data": {
    "contract_id": 1,
    "quotation_id": 1,
    "contract_terms": "Full kitchen renovation per revised quotation, 75-day completion.",
    "contract_status": "Active",
    "date_signed": "2025-01-22"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Schedules</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/schedule</span>
                            </div>
                            <div class="route-note">Create a schedule.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "project_id": 1,
  "milestone": "Cabinet installation",
  "start_date": "2025-02-01",
  "end_date": "2025-02-10"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Schedule added.",
  "data": {
    "schedule_id": 1,
    "project_id": 1,
    "milestone": "Cabinet installation",
    "start_date": "2025-02-01",
    "end_date": "2025-02-10"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/schedule/{project_id}</span>
                            </div>
                            <div class="route-note">Get schedules by project. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Schedule retrieved.",
  "data": [
    {
      "schedule_id": 1,
      "project_id": 1,
      "milestone": "Cabinet installation",
      "start_date": "2025-02-01",
      "end_date": "2025-02-10"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/schedule/update</span>
                            </div>
                            <div class="route-note">Update a schedule.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "milestone": "Cabinet and tile installation",
  "start_date": "2025-02-01",
  "end_date": "2025-02-15"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Schedule updated.",
  "data": {
    "schedule_id": 1,
    "project_id": 1,
    "milestone": "Cabinet and tile installation",
    "start_date": "2025-02-01",
    "end_date": "2025-02-15"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/schedule/{schedule_id}</span>
                            </div>
                            <div class="route-note">Delete a schedule. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Schedule deleted.",
  "data": {
    "schedule_id": 1,
    "project_id": 1,
    "milestone": "Cabinet and tile installation",
    "start_date": "2025-02-01",
    "end_date": "2025-02-15"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Progress Logs</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/progress</span>
                            </div>
                            <div class="route-note">Create a progress log.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "project_id": 1,
  "progress_notes": "Cabinet frames installed and leveled.",
  "percent_complete": 45,
  "photo_path": "/storage/progress/kitchen-45.jpg"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Log created.",
  "data": {
    "log_id": 1,
    "project_id": 1,
    "progress_notes": "Cabinet frames installed and leveled.",
    "percent_complete": 45,
    "photo_path": "/storage/progress/kitchen-45.jpg",
    "date_logged": "2025-02-05"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/progress/{project_id}</span>
                            </div>
                            <div class="route-note">Get progress logs by project. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Progress retrieved.",
  "data": [
    {
      "log_id": 1,
      "project_id": 1,
      "progress_notes": "Cabinet frames installed and leveled.",
      "percent_complete": 45,
      "photo_path": "/storage/progress/kitchen-45.jpg",
      "date_logged": "2025-02-05"
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/progress/update</span>
                            </div>
                            <div class="route-note">Update a progress log.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "progress_notes": "Tiles laid and grouted; countertop pending.",
  "percent_complete": 70,
  "photo_path": "/storage/progress/kitchen-70.jpg"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Log updated.",
  "data": {
    "log_id": 1,
    "project_id": 1,
    "progress_notes": "Tiles laid and grouted; countertop pending.",
    "percent_complete": 70,
    "photo_path": "/storage/progress/kitchen-70.jpg",
    "date_logged": "2025-02-05"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/progress/{progress_id}</span>
                            </div>
                            <div class="route-note">Delete a progress log. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Progress deleted.",
  "data": {
    "log_id": 1,
    "project_id": 1,
    "progress_notes": "Tiles laid and grouted; countertop pending.",
    "percent_complete": 70,
    "photo_path": "/storage/progress/kitchen-70.jpg",
    "date_logged": "2025-02-05"
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>System</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/health</span>
                                <span class="auth-badge">Public</span>
                            </div>
                            <div class="route-note">Health check. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": "OK",
  "message": "DND BuildAI API is running."
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Notifications</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/notification</span>
                            </div>
                            <div class="route-note">Create a notification.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "user_id": 1,
  "project_id": 1,
  "notification_title": "Quotation Updated",
  "notification_message": "Your quotation QT-2025-001 was updated.",
  "notification_type": "quotation update",
  "is_read": false
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Notification created.",
  "data": {
    "notification_id": 1,
    "user_id": 1,
    "project_id": 1,
    "notification_title": "Quotation Updated",
    "notification_message": "Your quotation QT-2025-001 was updated.",
    "notification_type": "quotation update",
    "is_read": false
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/notification/{user_id}</span>
                            </div>
                            <div class="route-note">Get notifications by user. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Notification created.",
  "data": [
    {
      "notification_id": 1,
      "user_id": 1,
      "project_id": 1,
      "notification_title": "Quotation Updated",
      "notification_message": "Your quotation QT-2025-001 was updated.",
      "notification_type": "quotation update",
      "is_read": false
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/notification/update</span>
                            </div>
                            <div class="route-note">Update a notification.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "user_id": 1,
  "project_id": 1,
  "notification_title": "Quotation Updated",
  "notification_message": "Your quotation QT-2025-001 was accepted.",
  "notification_type": "quotation update",
  "is_read": true
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Notification created.",
  "data": {
    "notification_id": 1,
    "user_id": 1,
    "project_id": 1,
    "notification_title": "Quotation Updated",
    "notification_message": "Your quotation QT-2025-001 was accepted.",
    "notification_type": "quotation update",
    "is_read": true
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/notification/{notification_id}</span>
                            </div>
                            <div class="route-note">Delete a notification. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Notification deleted.",
  "data": {
    "notification_id": 1,
    "user_id": 1,
    "project_id": 1,
    "notification_title": "Quotation Updated",
    "notification_message": "Your quotation QT-2025-001 was accepted.",
    "notification_type": "quotation update",
    "is_read": true
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Feedback</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/feedback</span>
                            </div>
                            <div class="route-note">Create feedback.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "inquiry_id": 1,
  "project_id": 1,
  "user_id": 1,
  "quotation_id": 1,
  "feedback_type": "project",
  "feedback_message": "Great progress on the renovation."
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Feedback created.",
  "data": {
    "feedback_id": 1,
    "inquiry_id": 1,
    "project_id": 1,
    "user_id": 1,
    "quotation_id": 1,
    "feedback_type": "project",
    "feedback_message": "Great progress on the renovation."
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/feedback/{user_id}</span>
                            </div>
                            <div class="route-note">Get feedback by user. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Feedback created.",
  "data": [
    {
      "feedback_id": 1,
      "inquiry_id": 1,
      "project_id": 1,
      "user_id": 1,
      "quotation_id": 1,
      "feedback_type": "project",
      "feedback_message": "Great progress on the renovation."
    }
  ]
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method put">PUT</span>
                                <span class="route-path">/api/feedback/update</span>
                            </div>
                            <div class="route-note">Update feedback.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "quotation_id": 1,
  "feedback_type": "project",
  "feedback_message": "Updated: very satisfied with the result."
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Feedback created.",
  "data": {
    "feedback_id": 1,
    "inquiry_id": 1,
    "project_id": 1,
    "user_id": 1,
    "quotation_id": 1,
    "feedback_type": "project",
    "feedback_message": "Updated: very satisfied with the result."
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/feedback/{feedback_id}</span>
                            </div>
                            <div class="route-note">Delete feedback. No request body.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Feedback created.",
  "data": {
    "feedback_id": 1,
    "inquiry_id": 1,
    "project_id": 1,
    "user_id": 1,
    "quotation_id": 1,
    "feedback_type": "project",
    "feedback_message": "Updated: very satisfied with the result."
  }
}</code></pre>
                        </article>
                    </div>
                </div>

                <div class="docs-group">
                    <h2>Images</h2>
                    <div class="route-list">
                        <article class="route-item">
                            <div class="route-line">
                                <span class="method post">POST</span>
                                <span class="route-path">/api/image</span>
                            </div>
                            <div class="route-note">Upload an image (multipart/form-data).</div>
                            <div class="route-note">Request body (form fields):</div>
                            <pre class="sample"><code>path: "inquiries"        (string, required)
user_id: 1               (integer, required)
image: &lt;file&gt;            (jpg|jpeg|png|webp, max 10MB)</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Image saved to path inquiries/1/abc123.jpg",
  "data": {
    "path": "inquiries/1/abc123.jpg"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/image/base64?path={path}</span>
                            </div>
                            <div class="route-note">Get an image as base64. Pass <code>path</code> as query param.</div>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "OK",
  "data": {
    "base64": "/9j/4AAQSkZJRgABAQ...",
    "mime_type": "image/jpeg"
  }
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method get">GET</span>
                                <span class="route-path">/api/image/load?path={path}</span>
                            </div>
                            <div class="route-note">Stream an image file. Pass <code>path</code> as query param. Returns the binary image on success (not JSON).</div>
                            <div class="route-note">Sample error response:</div>
                            <pre class="sample"><code>{
  "status": 404,
  "message": "Not exist: inquiries/1/missing.jpg",
  "data": []
}</code></pre>
                        </article>

                        <article class="route-item">
                            <div class="route-line">
                                <span class="method delete">DELETE</span>
                                <span class="route-path">/api/image/delete</span>
                            </div>
                            <div class="route-note">Delete an image by path.</div>
                            <div class="route-note">Request body:</div>
                            <pre class="sample"><code>{
  "path": "inquiries/1/abc123.jpg"
}</code></pre>
                            <div class="route-note">Sample response:</div>
                            <pre class="sample"><code>{
  "status": 200,
  "message": "Image in path: inquiries/1/abc123.jpg is deleted.",
  "data": []
}</code></pre>
                        </article>
                    </div>
                </div>
            </div>

        </main>

        <footer>
             SACIL GWAPO
        </footer>
    </section>

    <script>
        const discoverButton = document.getElementById('discoverButton');
        const discoverPanel = document.getElementById('discoverPanel');
        const container = document.querySelector('.container');

        function setDiscoverState(open) {
            discoverPanel.hidden = !open;
            discoverButton.setAttribute('aria-expanded', String(open));
            discoverButton.textContent = open ? 'Hide Routes' : 'Discover API';
            container.classList.toggle('expanded', open);
            document.body.classList.toggle('docs-open', open);

            if (open) {
                discoverPanel.scrollTop = 0;
            }
        }

        discoverButton.addEventListener('click', () => {
            setDiscoverState(discoverPanel.hidden);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !discoverPanel.hidden) {
                setDiscoverState(false);
                discoverButton.focus();
            }
        });
    </script>

</body>
</html>
