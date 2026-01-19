<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .profile-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
        }

        .profile-header {
            display: flex;
            gap: 30px;
            align-items: start;
            margin-bottom: 30px;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 12px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .profile-info p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 4px;
        }

        .section-title {
            font-size: 22px;
            color: #1e293b;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #667eea;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .info-item-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .info-item-value {
            font-size: 16px;
            color: #1e293b;
            font-weight: 500;
        }

        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .subjects-table th {
            background-color: #f1f5f9;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
        }

        .subjects-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
        }

        .subjects-table tr:hover {
            background-color: #f8fafc;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
            }

            .profile-photo {
                width: 120px;
                height: 120px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="#" class="nav-brand">Student Portal</a>
            <div class="nav-links" style="gap: 40px;">
                <span style="color: #64748b;">Welcome, <?php echo htmlspecialchars(getSession('name')); ?></span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </div>
    </nav>

    <!-- Profile Content -->
    <div class="profile-hero">
        <div class="container">
            <div class="profile-header" id="profileHeader">
                <div class="spinner" style="width: 150px; height: 150px;"></div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Personal Information -->
        <div style="margin-bottom: 40px;">
            <h2 class="section-title">Personal Information</h2>
            <div class="info-grid" id="personalInfo">
                <div class="spinner"></div>
            </div>
        </div>

        <!-- Academic Information -->
        <div style="margin-bottom: 40px;">
            <h2 class="section-title">Academic Information</h2>
            <div class="info-grid" id="academicInfo">
                <div class="spinner"></div>
            </div>
        </div>

        <!-- Enrolled Subjects -->
        <div style="margin-bottom: 40px;">
            <h2 class="section-title">Enrolled Subjects</h2>
            <div style="overflow-x: auto;">
                <table class="subjects-table" id="subjectsTable">
                    <thead>
                        <tr>
                            <th>Subject Name</th>
                            <th>Subject Code</th>
                            <th>Credits</th>
                        </tr>
                    </thead>
                    <tbody id="subjectsBody">
                        <tr><td colspan="3" style="text-align: center;"><div class="spinner"></div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="button-group">
            <button class="logout-btn" onclick="logout()" style="flex: 1; text-align: center;">Logout</button>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        async function loadStudentProfile() {
            try {
                const response = await apiCall('profile.php', {
                    method: 'GET'
                });

                if (!response.success) {
                    throw new Error(response.message || 'Failed to load profile');
                }

                const data = response.data;

                // Render profile header
                renderProfileHeader(data);

                // Render personal info
                renderPersonalInfo(data);

                // Render academic info
                renderAcademicInfo(data);

                // Render subjects
                renderSubjects(data.subjects || []);
            } catch (error) {
                showError(error.message || 'Failed to load student profile');
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            }
        }

        function renderProfileHeader(data) {
            const headerHTML = `
                <div class="profile-photo">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=300&h=300&fit=crop&crop=face" alt="Profile Photo">
                </div>
                <div class="profile-info">
                    <h1>${escapeHtml(data.name)}</h1>
                    <p><strong>Registration:</strong> ${escapeHtml(data.registrationNumber)}</p>
                    <p><strong>Department:</strong> ${escapeHtml(data.department)}</p>
                    <p><strong>Programme:</strong> ${escapeHtml(data.programme)}</p>
                </div>
            `;
            document.getElementById('profileHeader').innerHTML = headerHTML;
        }

        function renderPersonalInfo(data) {
            const html = `
                <div class="info-item">
                    <div class="info-item-label">Full Name</div>
                    <div class="info-item-value">${escapeHtml(data.name)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Father's Name</div>
                    <div class="info-item-value">${escapeHtml(data.fatherName)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Mother's Name</div>
                    <div class="info-item-value">${escapeHtml(data.motherName)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Date of Birth</div>
                    <div class="info-item-value">${escapeHtml(data.dateOfBirth)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Gender</div>
                    <div class="info-item-value">${escapeHtml(data.gender)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Category</div>
                    <div class="info-item-value">${escapeHtml(data.category)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Blood Group</div>
                    <div class="info-item-value">${escapeHtml(data.bloodGroup)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Email</div>
                    <div class="info-item-value">${escapeHtml(data.email)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Phone</div>
                    <div class="info-item-value">${escapeHtml(data.phone)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Address</div>
                    <div class="info-item-value">${escapeHtml(data.address)}</div>
                </div>
            `;
            document.getElementById('personalInfo').innerHTML = html;
        }

        function renderAcademicInfo(data) {
            const html = `
                <div class="info-item">
                    <div class="info-item-label">Programme</div>
                    <div class="info-item-value">${escapeHtml(data.programme)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Department</div>
                    <div class="info-item-value">${escapeHtml(data.department)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Semester</div>
                    <div class="info-item-value">${escapeHtml(data.semester)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Batch</div>
                    <div class="info-item-value">${escapeHtml(data.batch)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Roll Number</div>
                    <div class="info-item-value">${escapeHtml(data.rollNumber)}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">CGPA</div>
                    <div class="info-item-value">${escapeHtml(data.cgpa.toString())}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Attendance</div>
                    <div class="info-item-value">${escapeHtml(data.attendance)}</div>
                </div>
            `;
            document.getElementById('academicInfo').innerHTML = html;
        }

        function renderSubjects(subjects) {
            if (!subjects || subjects.length === 0) {
                document.getElementById('subjectsBody').innerHTML = '<tr><td colspan="3" style="text-align: center; color: #64748b;">No subjects enrolled</td></tr>';
                return;
            }

            const html = subjects.map(subject => `
                <tr>
                    <td>${escapeHtml(subject.name)}</td>
                    <td>${escapeHtml(subject.code)}</td>
                    <td>${subject.credits}</td>
                </tr>
            `).join('');

            document.getElementById('subjectsBody').innerHTML = html;
        }

        async function logout() {
            if (confirm('Are you sure you want to logout?')) {
                try {
                    await apiCall('auth.php?action=logout', {
                        method: 'POST'
                    });
                    showSuccess('Logged out successfully!');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1000);
                } catch (error) {
                    showError(error.message);
                }
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Load profile on page load
        loadStudentProfile();
    </script>
</body>
</html>
