// Modal functions for Products
function openAddModal() {
  document.getElementById("productForm").reset()
  document.getElementById("formAction").value = "add"
  document.getElementById("productId").value = ""
  document.getElementById("productModal").style.display = "block"
}

function closeModal() {
  document.getElementById("productModal").style.display = "none"
}

function editProduct(productId) {
  // In a real implementation, fetch product details and populate form
  openAddModal()
  document.getElementById("formAction").value = "edit"
  document.getElementById("productId").value = productId
}

// Modal functions for Riders
function openAddRiderModal() {
  document.getElementById("riderModal").style.display = "block"
}

function closeRiderModal() {
  document.getElementById("riderModal").style.display = "none"
}

// Update order status
function updateOrderStatus(orderId, status) {
  const formData = new FormData()
  formData.append("order_id", orderId)
  formData.append("status", status)

  fetch("../api/update_order_status.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert("Order status updated successfully")
      }
    })
    .catch((error) => console.error("Error updating order status:", error))
}

// Update rider status
function updateRiderStatus(riderId, status) {
  const formData = new FormData()
  formData.append("rider_id", riderId)
  formData.append("action", "update_status")
  formData.append("status", status)

  fetch("../admin/riders.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        console.log("Rider status updated")
      }
    })
    .catch((error) => console.error("Error updating rider status:", error))
}

// Close modal on outside click
window.onclick = (event) => {
  const productModal = document.getElementById("productModal")
  const riderModal = document.getElementById("riderModal")

  if (event.target === productModal) {
    productModal.style.display = "none"
  }
  if (event.target === riderModal) {
    riderModal.style.display = "none"
  }
}
