<?php
function calculateTicketPrice($age, $isTuesday) {
    $price = 10; // Adult price
    
    // Determine price based on age
    if ($age < 12) {
        $price = 5; // Children's price
    } elseif ($age >= 60) {
        $price = 7; // Senior price
    }
    
    // Apply Tuesday discount
    if ($isTuesday) {
        $price -= 2;
    }
    
    return $price;
}

// Example usage:
$age = 15;  // Change the age to test
$isTuesday = date('N') == 2; // Check if today is Tuesday
$ticketPrice = calculateTicketPrice($age, $isTuesday);
echo "Ticket price: $" . $ticketPrice;
?>