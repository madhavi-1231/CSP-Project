<!DOCTYPE html>
<html>
<head>
  <title>Generate Certificate</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      text-align: center;
      padding: 50px;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 10px;
      display: inline-block;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    input {
      padding: 10px;
      margin: 10px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background: #007BFF;
      color: white;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
      border-radius: 5px;
    }
    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <h2>🎓 Certificate Generator</h2>
  <form method="POST" action="generate_certificate.php">
    <input type="text" name="studentName" placeholder="Enter Your Name" required><br>
    <input type="text" name="courseName" placeholder="Enter Course Name" required><br>
    <button type="submit">Generate Certificate</button>
  </form>
  <?php
require('fpdf/fpdf.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentName = $_POST['studentName'];
    $courseName = $_POST['courseName'];

    // Create PDF
    $pdf = new FPDF('L', 'mm', 'A4'); // L=Landscape
    $pdf->AddPage();

    // Background color
    $pdf->SetFillColor(230, 240, 255);
    $pdf->Rect(0, 0, 297, 210, 'F');

    // Title
    $pdf->SetFont('Arial', 'B', 28);
    $pdf->SetTextColor(0, 51, 102);
    $pdf->Cell(0, 40, 'Certificate of Completion', 0, 1, 'C');

    // Subtitle
    $pdf->SetFont('Arial', '', 16);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 10, 'This is proudly presented to', 0, 1, 'C');

    // Student Name
    $pdf->SetFont('Arial', 'B', 26);
    $pdf->SetTextColor(0, 102, 204);
    $pdf->Cell(0, 30, $studentName, 0, 1, 'C');

    // Course Name
    $pdf->SetFont('Arial', '', 16);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->Cell(0, 10, "For successfully completing the course:", 0, 1, 'C');
    $pdf->SetFont('Arial', 'B', 20);
    $pdf->Cell(0, 20, $courseName, 0, 1, 'C');

    // Signature Section
    $pdf->Ln(20);
    $pdf->SetFont('Arial', '', 14);
    $pdf->Cell(130, 10, "_________________", 0, 0, 'C');
    $pdf->Cell(40, 10, "", 0, 0, 'C');
    $pdf->Cell(130, 10, "_________________", 0, 1, 'C');

    $pdf->Cell(130, 10, "Instructor Signature", 0, 0, 'C');
    $pdf->Cell(40, 10, "", 0, 0, 'C');
    $pdf->Cell(130, 10, "Date", 0, 1, 'C');

    // Output PDF
    $pdf->Output("D", "certificate.pdf"); // D = Download directly
}
?>

</body>
</html>
