
// This is for sidebar profile toggle functionality

const profileBtn = document.getElementById('profileBtn');
const sidebar = document.getElementById('profileSidebar');
const closeBtn = document.getElementById('closeBtn');

  profileBtn.addEventListener('click', () => {
    sidebar.classList.add('active');
  });

  closeBtn.addEventListener('click', () => {
    sidebar.classList.remove('active');
  });



// Preview Image Before Upload
function previewImg(event){
        let preview = document.getElementById('preview');

        var reader = new FileReader();       
        reader.onload = function(){
            preview.src = reader.result;
        }

        reader.readAsDataURL(event.target.files[0]);
   }


  // Rating

  function openRating() {
      document.getElementById("ratingModal").style.display = "flex";
    }

    function closeRating() {
      document.getElementById("ratingModal").style.display = "none";
    }


// Quantity Increment and Decrement
document.querySelectorAll(".plusBtn").forEach(btn => {
    btn.addEventListener("click", function () {
        const id = this.dataset.id;
        const qtyInput = document.querySelector(`.qty[data-id="${id}"]`);
        let currentQty = parseInt(qtyInput.value) || 1;
        qtyInput.value = currentQty + 1;
    });
});

document.querySelectorAll(".minusBtn").forEach(btn => {
    btn.addEventListener("click", function () {
        const id = this.dataset.id;
        const qtyInput = document.querySelector(`.qty[data-id="${id}"]`);
        let currentQty = parseInt(qtyInput.value) || 1;
        if (currentQty > 1) {
            qtyInput.value = currentQty - 1;
        }
    });
});

// Add to Cart Functionality

 document.getElementById("payment_Type").addEventListener("change", function () {
        let selected = parseInt(this.value);
        let payment = payments.find(item => item.id === selected);

        if (payment) {
            document.getElementById("acc_name").innerHTML = `Account Name : <span style="font-weight: 700">${payment.acc_name}</span>`;
            document.getElementById("acc_number").innerHTML = `Account Number : <span style="font-weight: 700">${payment.acc_number}</span>`;
        } else {
            document.getElementById("acc_name").innerHTML = `Account Name : <span style="font-weight: 700">-</span>`;
            document.getElementById("acc_number").innerHTML = `Account Number : <span style="font-weight: 700">-</span>`;
        }
    });



// Contact

function closeContact() {
  document.getElementById("contactContainer").style.display = "none";
}