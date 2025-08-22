<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Orders</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f4f6f9; padding:20px;}
    h1 {color:#333;}
    .order {background:white; padding:15px; margin:10px 0; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1);}
    .order p {margin:5px 0;}
    button {background:#4CAF50; color:white; border:none; padding:8px 12px; border-radius:5px; cursor:pointer;}
    button:hover {background:#45a049;}
  </style>
</head>
<body>
  <h1>Customer Orders</h1>
  <div id="orders"></div>

  <script>
    let orders = JSON.parse(localStorage.getItem("orders") || "[]");
    let container = document.getElementById("orders");
    if (orders.length === 0) {
      container.innerHTML = "<p>No orders yet.</p>";
    } else {
      orders.forEach((o, i) => {
        let div = document.createElement("div");
        div.className = "order";
        div.innerHTML = `
          <h3>Order #${i+1}</h3>
          <p><b>Name:</b> ${o.name}</p>
          <p><b>Phone:</b> ${o.phone}</p>
          <p><b>Address:</b> ${o.address}</p>
          <p><b>Total:</b> Rs ${o.total}</p>
          <button onclick="markDone(${i})">Mark Completed</button>
        `;
        container.appendChild(div);
      });
    }

    function markDone(i) {
      let orders = JSON.parse(localStorage.getItem("orders") || "[]");
      orders.splice(i,1);
      localStorage.setItem("orders", JSON.stringify(orders));
      location.reload();
    }
  </script>
</body>
</html>
