// fetch_totals.js

// Fetch total values from PHP (replace the URL with your actual PHP endpoint)
fetch('includes/fetch_totals.php')
    .then(response => response.json())
    .then(data => {
        document.getElementById('totalContainer').innerHTML = `
            <h3>Total Sales</h3>
            <h1>$${data.totalSales}</h1>
            <h3>Total Expenses</h3>
            <h1>$${data.totalExpenses}</h1>
            <h3>Total Income</h3>
            <h1>$${data.totalIncome}</h1>
        `;
    })
    .catch(error => console.error('Error fetching total values:', error));
