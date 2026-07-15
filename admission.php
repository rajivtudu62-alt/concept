<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concept Academy Admission Form</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            min-height: 100vh;
            padding-top: 100px;
        }

        .container {
            background: white;
            width: 90%;
            max-width: 600px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
            margin: 40px auto;
        }

        h1 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            background: #25D366;
            color: white;
            font-size: 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }

        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background: #0d47a1;
        }

        .logo h2 {
            color: white;
        }

        nav ul {
            display: flex;
            gap: 25px;
            list-style: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #ffd54f;
        }

        .container {
            margin-top: 120px;
        }

        footer {
            background: #111827;
            color: white;
            padding: 40px 8%;
            margin-top: 50px;
            text-align: center;
        }

        footer a {
            color: #ffd54f;
            text-decoration: none;
        }

        /* Responsive */

       @media(max-width:768px){

    header{
        flex-direction:column;
        padding:12px;
    }

    nav ul{
        flex-direction:column;
        gap:10px;
        margin-top:10px;
    }

    .container{
        width:95%;
        padding:20px;
        margin-top:120px;
    }

    h1{
        font-size:24px;
    }

    input,
    select,
    textarea{
        font-size:16px;
    }

    button{
        font-size:16px;
    }
}

        footer {
            background: #111827;
            color: white;
            padding: 50px 8% 20px;
            margin-top: 50px;
            text-align: center;
        }

        footer h3 {
            color: #ffd54f;
            margin-bottom: 10px;
            font-size: 24px;
        }

        footer p {
            margin: 8px 0;
            color: #ddd;
        }

        footer a {
            color: #ffd54f;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        footer hr {
            margin: 20px 0;
            border: none;
            height: 1px;
            background: #444;
        }

        /* Mobile Responsive */
        @media screen and (max-width:768px) {

            footer {
                padding: 40px 20px 15px;
            }

            footer h3 {
                font-size: 20px;
            }

            footer p {
                font-size: 14px;
            }
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            background: linear-gradient(135deg, #25D366, #1ebe5d);
            color: white;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 211, 102, .3);
        }
    </style>
</head>
<header>
    <div class="logo">
        <h2>CONCEPT ACADEMY</h2>
    </div>

    <nav>
        <ul>
            <li><a href="new.html">Home</a></li>
            <li><a href="whyud.html">Why Us</a></li>
            <li><a href="course.html">Courses</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="cont.html">Contact</a></li>
        </ul>
    </nav>
</header>

<body>

    <div class="container">

        <h1>Concept Academy Admission Form</h1>

        <form id="admissionForm">

        <form action="admission_process.php" method="POST">

            <div class="input-group">
                <label>Student Name</label>
                <input type="text" id="name" required>
            </div>

            <div class="input-group">
                <label>Father's Name</label>
                <input type="text" id="father" required>
            </div>

            <div class="input-group">
                <label>Mobile Number</label>
                <input type="tel" id="mobile" required>
            </div>

            <div class="input-group">
                <label>Select Class</label>
                <select id="studentClass" required>
                    <option value="">Choose Class</option>
                    <option>Class 6</option>
                    <option>Class 7</option>
                    <option>Class 8</option>
                    <option>Class 9</option>
                    <option>Class 10</option>
                    <option>Class 11 Science</option>
                    <option>Class 11 Arts</option>
                    <option>Class 12 Science</option>
                    <option>Class 12 Arts</option>
                </select>
            </div>

            <div class="input-group">
                <label>Address</label>
                <textarea id="address" rows="3"></textarea>
            </div>

            <button type="submit">Submit Admission Request</button>

        </form>

    </div>

    <script>
        document.getElementById("admissionForm").addEventListener("submit", function (e) {

            e.preventDefault();

            let name = document.getElementById("name").value;
            let father = document.getElementById("father").value;
            let mobile = document.getElementById("mobile").value;
            let studentClass = document.getElementById("studentClass").value;
            let address = document.getElementById("address").value;

            let message =
                `🎓 New Admission Enquiry

Student Name: ${name}
Father's Name: ${father}
Mobile: ${mobile}
Class: ${studentClass}
Address: ${address}`;
    </script>
    <footer>

        <h3>CONCEPT ACADEMY</h3>

        <p>Learn Concepts, Achieve Success</p>

        <hr>

        <p>📞 +91 6203293204</p>
        <p>📧 conceptacademy@gmail.com</p>

        <p>© 2026 CONCEPT ACADEMY | All Rights Reserved</p>

    </footer>
</body>

</html>