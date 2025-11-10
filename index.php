<?php
require_once("TCPDF-main/tcpdf.php");

$data = [
  "user" => [
    "name" => "Jon Doe",
    "address" => [
      "street" => "32 Nowhere Road",
      "zip" => 300102
    ]
  ],
  "reciepient" => [
    "name" => "Miss Snow",
    "address" => [
      "street" => "40 Anywhere Road",
      "zip" => 300105,
      "province" => "Rivers"
    ]
  ],
  "invoice_id" => "001",
  "createdAt" => "10th September 2025",
  "project" => [
    "building" => [
      "apartmentId" => "102348593",
      "address" => "19 Mike Amadi Street",
      "location" => "Ground Floor, Left"
    ],
    "createdAt" => "10 th September 2025",
    "projectNumber" => "20",
    "positions" => [
      [
        "external_id" => "106.08.01.0200",
        "crowd" => "1.00",
        "section" => [
          "Apartment"
        ],
        "price" => 154.27
      ],
      [
        "external_id" => "206.01.01.0610",
        "crowd" => "1.00",
        "section" => [
          "Toilet",
          "Bathroom"
        ],
        "price" => 28.17
      ],
      [
        "external_id" => "306.03.01.0410",
        "crowd" => "1.00",
        "section" => [
          "Apartment"
        ],
        "price" => 137.6
      ],
      [
        "external_id" => "406.03.02.0180",
        "crowd" => "1.00",
        "section" => [
          "Apartment"
        ],
        "price" => 339.7
      ],
      [
        "external_id" => "506.03.02.0570",
        "crowd" => "1.00",
        "section" => [
          "Bathroom",
          "Kitchen",
          "Hallway",
          "Apartment"
        ],
        "price" => 52.9
      ],
      [
        "external_id" => "606.07.03.0100",
        "crowd" => "2.00",
        "section" => [
          "Kitchen",
          "Room",
          "Entrance"
        ],
        "price" => 255.41
      ],
      [
        "external_id" => "706.07.03.0110",
        "crowd" => "1.00",
        "section" => [
          "Room",
          "Bedroom"
        ],
        "price" => 383.11
      ],
      [
        "external_id" => "806.07.03.0120",
        "crowd" => "1.00",
        "section" => [
          "Room",
          "Living room"
        ],
        "price" => 574.67
      ],
      [
        "external_id" => "1706.09.01.0010",
        "crowd" => "1.50",
        "section" => [
          "Apartment"
        ],
        "price" => 208.28
      ]
    ]
  ]
];

class MYPDF extends TCPDF
{
  function AddUserDetails($data)
  {
    $this->setY($this->GetY() + 5);
    $this->Cell(60, 4, $data['user']['name'], 0, true, 'L');
    $this->Cell(60, 4, $data['user']['address']['street'], 0, true, 'L');
    $this->Cell(60, 4, $data['user']['address']['zip'], 0, true, 'L');
  }

  public function Header()
  {

    $imagePath = 'http://localhost/net_pdf/7.jpg';

    $this->Image($imagePath, $this->getPageWidth()/2.5, 6, 25, 25, 'JPG');
  }

  function AddReciepientDetails($data)
  {
    $this->Cell($this->getPageWidth() - 30, 4, 'Customer', 0, true, 'R');
    $this->SetFont('helvetica', '', 10);
    $this->Cell($this->getPageWidth() - 30, 4, $data['reciepient']['name'], 0, true, 'R');
    $this->Cell($this->getPageWidth() - 30, 4, $data['reciepient']['address']['street'], 0, true, 'R');
    $this->Cell($this->getPageWidth() - 30, 4, $data['reciepient']['address']['zip'] . $data['reciepient']['address']['province'], 0, true, 'R');
    $this->Ln(20);
  }

  function AddDates($data)
  {
    $this->Ln(2);
    $this->SetFont('helvetica', 'B', 14);
    $this->Cell(100, 6, 'The Invoice', 0, true, 'L');
    $this->SetFont('helvetica', 'B', 8);
    $this->Cell(60, 4, 'Invoice: no:' . $data["invoice_id"], 0, true, 'L');

    $this->setY($this->GetY() - 4);

    $this->Cell($this->getPageWidth() - 47, 4, 'Invoice Date:', 0, false, 'R');
    $this->Cell($this->getPageWidth() - 30, 4, date("Y-m-d", strtotime($data["createdAt"])), 0, true);

    $this->Ln(5);
    $this->SetFillColor(179, 218, 255);

    $this->writeHTMLCell($this->getPageWidth() - 26, 30, 10, $this->GetY(), '', 0, true, true,);

    $this->setXY(15, $this->GetY() - 25);
    $this->SetFont('helvetica', 'B', 8);
  }

  function padNumber(?int $number): string
  {
    // Return an empty string if the number is null or zero
    if ($number === null || $number === 0) {
      return "";
    }

    // Convert the number to a string
    $numberStr = (string)$number;

    // Calculate the length of padding required
    $paddingLength = 4 - strlen($numberStr);

    // Create the padding string
    $padding = str_repeat("0", max(0, $paddingLength));

    // Return the padded number
    return $padding . $numberStr;
  }


  function formatCurrency($val)
  {
    return number_format($val, 2, '.', ',');
  }

  function AddTable($data)
  {
    $this->Cell(30, 10, "Project Number", false, false);
    $this->Cell(40, 10, "House Number", false, false);
    $this->Cell(55, 10, "Address", false, false);
    $this->Cell(30, 10, "Location", false, true);
    $this->SetFont('helvetica', 'L', 8);
    $this->setX($this->GetX() + 5);
    $this->Cell(30, 10, "MAGGA-" . $this->padNumber($data['project']['projectNumber']), false, false);

    $this->Cell(40, 10, $data['project']['building']['apartmentId'], false, false);

    $this->Cell(55, 10, $data['project']['building']['address'], false, false);

    $this->Cell(30, 10, $data['project']['building']['location'], false, false);

    $this->setY($this->Gety() + 10);
  }

  function AddPositions($data)
  {
    $this->writeHTMLCell($this->getPageWidth() - 26, 8, 10, $this->GetY() + 10, '', 0, true, true,);

    $this->setXY(20, $this->GetY() - 9);
    $this->SetFont('helvetica', 'B', 8);


    $this->Cell(25, 10, "Position", false, false);
    $this->Cell(72, 10, " ", false, false);
    $this->setX($this->GetX() + 9);
    $this->Cell(28, 10, "Crowd", false, false);
    // $this->setX($this->GetX() + 4);
    $this->Cell(28, 10, "Price", false, false);
    $this->Cell(28, 10, "Total", false, false);
    $sub_total = 0;
    $this->setY($this->GetY() + 10);
    foreach ($data['project']['positions'] as $positionIndex => $value) {
      $this->Ln(5);

      $this->Cell(5, 10, ' ', false, false);


      $this->SetFont('helvetica', 'L', 8);
      $this->Cell(25, 10, $value['external_id'], false, false);
      $this->MultiCell(72, 40, ' ', false, false, false, false);
      $this->setX($this->GetX() + 9);
      $this->Cell(28, 10, $value['crowd'], false, false);
      $this->Cell(28, 10, "€" . $this->formatCurrency($value['price']), false, false);

      $this->Cell(28, 10, "€" . $this->formatCurrency($value['price'] * intval($value['crowd'])), false, false);
      $this->Ln(9);
      $this->Line(15, $this->GetY(), $this->getPageWidth() - 15, $this->GetY());
      
      $sub_total += ($value['price'] * intval($value['crowd']));
    }
    $this->Ln(20);
    $this->setX($this->getPageWidth() - 44);
    $this->Cell(28, 10, "Total: €" . $this->formatCurrency($sub_total), false, false);
    
  }
}

$pdf = new MYPDF('P', 'mm', 'A4');

$pdf->SetFont('helvetica', '', 10);

$pdf->AddPage();

$pdf->AddUserDetails($data);
$pdf->setY($pdf->GetY() - 14);
$pdf->AddReciepientDetails($data);
$pdf->AddDates($data);
$pdf->AddTable($data);
$pdf->AddPositions($data);


$pdf->Output('draft.pdf', 'I');
