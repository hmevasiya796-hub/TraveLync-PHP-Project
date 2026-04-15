<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TraveLync</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; background-color: #f4f7f6; color: #3f3f3f; height: 100vh; overflow: hidden; }

        
        .sidebar {
            width: 260px;
            background-color: #0A192F;
            color: white;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }
        .sidebar-header { padding: 25px; font-size: 28px; font-weight: bold; color: #0019e6; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); font-family: "Eagle Lake", cursive; }
        .nav-links { list-style: none; padding: 20px 0; flex-grow: 1; }
        .nav-links li { padding: 15px 25px; cursor: pointer; font-size: 16px; transition: 0.3s; color: #cccccc; }
        .nav-links li:hover, .nav-links li.active { background-color: #0019e6; color: white; border-left: 5px solid #ffffff; }
        .logout-btn { padding: 20px; text-align: center; background-color: #e60000; cursor: pointer; color: white; font-weight: bold; }
        .logout-btn:hover { background-color: #b30000; }

        
        .main-content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { color: #0A192F; font-size: 28px; }
        .admin-profile { background: white; padding: 10px 20px; border-radius: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); color: #0019e6; font-weight: bold; }

        
        .section { display: none; animation: fadeIn 0.4s; }
        .section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); text-align: center; }
        .stat-card h3 { color: #555; font-size: 18px; margin-bottom: 10px; }
        .stat-card h2 { color: #0019e6; font-size: 36px; }

       
        .table-container { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        .table-container h2 { color: #0A192F; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eaeaea; }
        th { background-color: #f8f9fa; color: #0019e6; font-weight: 600; }
        .btn-action { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; color: white; font-family: 'Poppins'; }
        .btn-confirm { background-color: #28a745; }
        .btn-delete { background-color: #dc3545; }

       
        .upload-form { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .upload-form input, .upload-form select { padding: 12px; border: 1px solid #ccc; border-radius: 8px; width: 200px; font-family: 'Poppins'; }
        .upload-form button { padding: 12px 25px; background-color: #0019e6; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-family: 'Poppins'; }
        
        
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; }
            .nav-links { display: flex; flex-wrap: wrap; justify-content: center; padding: 10px; }
            .nav-links li { padding: 10px; border-left: none; border-bottom: 3px solid transparent; }
            .nav-links li:hover, .nav-links li.active { border-left: none; border-bottom: 3px solid #ffffff; }
            .stats-grid { grid-template-columns: 1fr; }
            .upload-form input { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">TraveLync<br><span style="font-size: 14px; color: white; font-family: 'Poppins';">Admin Panel</span></div>
        <ul class="nav-links">
            <li class="active" onclick="switchTab('dashboard', this)">📊 Dashboard</li>
            <li onclick="switchTab('bookings', this)">🎫 Manage Bookings</li>
            <li onclick="switchTab('routes', this)">🛣️ Upload Routes</li>
            <li onclick="switchTab('feedback', this)">📩 User Feedback</li>
        </ul>
        <div class="logout-btn" onclick="adminLogout()">Log Out</div>
    </div>

    <div class="main-content">
        <div class="header">
            <h1 id="pageTitle">Dashboard Overview</h1>
            <div class="admin-profile">Hi, Admin</div>
        </div>

        <div id="dashboard" class="section active">
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Bookings</h3>
                    <h2>124</h2>
                </div>
                <div class="stat-card">
                    <h3>Active Routes</h3>
                    <h2>45</h2>
                </div>
                <div class="stat-card">
                    <h3>Pending Feedbacks</h3>
                    <h2>8</h2>
                </div>
            </div>
            <div class="table-container">
                <h2>Recent Activity</h2>
                <p>Welcome to the TraveLync control center. Use the sidebar to manage your application.</p>
            </div>
        </div>

        <div id="bookings" class="section">
            <div class="table-container">
                <h2>Ticket Confirmation Queue</h2>
                <table>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <td>#B-9821</td>
                        <td>Rahul Sharma</td>
                        <td>Mumbai to Pune (Bus)</td>
                        <td style="color: #e6a800; font-weight: bold;">Pending</td>
                        <td><button class="btn-action btn-confirm" onclick="alert('Ticket Confirmed!')">Confirm</button></td>
                    </tr>
                    <tr>
                        <td>#T-4432</td>
                        <td>Neha Verma</td>
                        <td>Delhi to Manali (Train)</td>
                        <td style="color: green; font-weight: bold;">Confirmed</td>
                        <td><button class="btn-action btn-delete">Cancel</button></td>
                    </tr>
                </table>
            </div>
        </div>

        <div id="routes" class="section">
            <div class="table-container" style="margin-bottom: 30px;">
                <h2>Add New Route</h2>
                <div class="upload-form">
                    <select id="transportType">
                        <option value="bus">Bus</option>
                        <option value="train">Train</option>
                        <option value="plane">Flight</option>
                    </select>
                    <input type="text" placeholder="From Location">
                    <input type="text" placeholder="To Location">
                    <input type="text" placeholder="Price (e.g. ₹850)">
                    <button onclick="alert('New Route Added Successfully!')">Upload Route</button>
                </div>
            </div>
            
            <div class="table-container">
                <h2>Active Routes</h2>
                <table>
                    <tr>
                        <th>Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <td>🚌 Bus</td>
                        <td>Mumbai</td>
                        <td>Pune</td>
                        <td>₹800</td>
                        <td><button class="btn-action btn-delete">Remove</button></td>
                    </tr>
                </table>
            </div>
        </div>

        <div id="feedback" class="section">
            <div class="table-container">
                <h2>Customer Messages</h2>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <td>Amit Patel</td>
                        <td>amit@gmail.com</td>
                        <td>The booking process was very smooth. Thanks!</td>
                        <td><button class="btn-action btn-confirm">Mark Read</button></td>
                    </tr>
                    <tr>
                        <td>Priya Singh</td>
                        <td>priya@test.com</td>
                        <td>Can I change my boarding point?</td>
                        <td><button class="btn-action btn-confirm" style="background-color: #0019e6;">Reply</button></td>
                    </tr>
                </table>
            </div>
        </div>

    </div>

    <script>
        // JS to switch between tabs
        function switchTab(tabId, element) {
            // Remove active class from all links and sections
            document.querySelectorAll('.nav-links li').forEach(li => li.classList.remove('active'));
            document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
            
            // Add active class to clicked link and corresponding section
            element.classList.add('active');
            document.getElementById(tabId).classList.add('active');

            // Update Page Title
            const titles = {
                'dashboard': 'Dashboard Overview',
                'bookings': 'Manage Bookings',
                'routes': 'Route Management',
                'feedback': 'User Feedback & Support'
            };
            document.getElementById('pageTitle').innerText = titles[tabId];
        }

        // Dummy Logout
        function adminLogout() {
            alert("Admin Logged Out");
            window.location.href = "index.html"; // Go back to main site
        }
    </script>
</body>
</html>