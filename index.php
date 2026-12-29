<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Technical Event Registration</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js" defer></script>
</head>
<body>
    <main class="page">
        <h1>College Technical Event Registration</h1>
        <h2>Registration Form</h2>

        <form id="registrationForm" action="submit.php" method="POST" novalidate>
            <table class="form-table">
                <tbody>
                    <tr>
                        <th scope="row"><label for="fullName">Full Name</label></th>
                        <td>
                            <input type="text" id="fullName" name="full_name" maxlength="70" autocomplete="name" required>
                            <small class="field-error" data-error-for="full_name" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="email">Email Address</label></th>
                        <td>
                            <input type="email" id="email" name="email" maxlength="120" autocomplete="email" required>
                            <small class="field-error" data-error-for="email" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mobile">Mobile Number</label></th>
                        <td>
                            <input type="tel" id="mobile" name="mobile" maxlength="10" minlength="10" inputmode="numeric" pattern="[0-9]{10}" autocomplete="tel-national" required>
                            <small class="field-error" data-error-for="mobile" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="college">College Name</label></th>
                        <td>
                            <input type="text" id="college" name="college" maxlength="120" required>
                            <small class="field-error" data-error-for="college" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="department">Department</label></th>
                        <td>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science and Engineering">Computer Science and Engineering</option>
                                <option value="Information Science and Engineering">Information Science and Engineering</option>
                                <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                                <option value="Electrical and Electronics Engineering">Electrical and Electronics Engineering</option>
                                <option value="Mechanical Engineering">Mechanical Engineering</option>
                                <option value="Civil Engineering">Civil Engineering</option>
                                <option value="Other">Other</option>
                            </select>
                            <small class="field-error" data-error-for="department" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="eventName">Select Event</label></th>
                        <td>
                            <select id="eventName" name="event_name" required>
                                <option value="">Select Event</option>
                                <option value="Web Development Workshop">Web Development Workshop</option>
                                <option value="AI and Machine Learning Seminar">AI and Machine Learning Seminar</option>
                                <option value="Coding Contest">Coding Contest</option>
                                <option value="Project Expo">Project Expo</option>
                                <option value="Cybersecurity Awareness Session">Cybersecurity Awareness Session</option>
                            </select>
                            <small class="field-error" data-error-for="event_name" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Declaration</th>
                        <td>
                            <label class="declaration-label" for="declaration">
                                <input type="checkbox" id="declaration" name="declaration" value="Yes" required>
                                I confirm that the information provided is correct.
                            </label>
                            <small class="field-error" data-error-for="declaration" aria-live="polite"></small>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="button-cell">
                            <button id="submitButton" type="submit">Submit</button>
                            <button type="reset" class="reset-button">Reset</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </main>
</body>
</html>
