// ================== BOOKING MODAL FUNCTIONALITY ==================

document.addEventListener('DOMContentLoaded', function() {
  
  const bookingModal = document.getElementById('bookingModal');
  const closeModalBtn = document.getElementById('closeModalBtn');
  const bookingForm = document.getElementById('bookingForm');
  const formMessage = document.getElementById('formMessage');
  const bookNowButtons = document.querySelectorAll('.btn-schedule');

  function openBookingModal() {
    bookingModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeBookingModal() {
    bookingModal.classList.remove('active');
    document.body.style.overflow = '';
    if (bookingForm) bookingForm.reset();
    formMessage.style.display = 'none';
    formMessage.innerHTML = '';
  }

  bookNowButtons.forEach(button => {
    button.addEventListener('click', openBookingModal);
  });

  if (closeModalBtn) {
    closeModalBtn.addEventListener('click', closeBookingModal);
  }

  if (bookingModal) {
    bookingModal.addEventListener('click', function(e) {
      if (e.target === bookingModal) closeBookingModal();
    });
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && bookingModal.classList.contains('active')) {
      closeBookingModal();
    }
  });

  const pickupDateInput = document.getElementById('pickupDate');
  if (pickupDateInput) {
    const today = new Date().toISOString().split('T')[0];
    pickupDateInput.setAttribute('min', today);
    pickupDateInput.value = today;
  }

  const mobileInput = document.getElementById('mobile');
  if (mobileInput) {
    mobileInput.addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      value = value.substring(0, 10);
      e.target.value = value;
    });
  }

  // ================== AJAX SUBMISSION ==================
  if (bookingForm) {
    bookingForm.addEventListener('submit', async function(e) {
      e.preventDefault();

      const submitBtn = bookingForm.querySelector('.btn-submit');
      const originalText = submitBtn.innerHTML;

      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

      const formData = new FormData(bookingForm);

      try {
        const response = await fetch('process-booking.php', {
          method: 'POST',
          body: formData
        });

        const rawText = await response.text();

        let data;
        try {
          data = JSON.parse(rawText);
        } catch (parseError) {
          console.error("Server returned non-JSON:", rawText);
          formMessage.className = 'form-message error';
          formMessage.textContent = 'Server error: ' + rawText.slice(0, 200);
          formMessage.style.display = 'block';
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
          return;
        }

        // SUCCESS RESPONSE
        if (data.success) {

          formMessage.className = 'form-message success';
          formMessage.textContent = data.message;
          formMessage.style.display = 'block';

          // 🔥 OPEN WHATSAPP IN NEW TAB
          if (data.whatsapp_link) {
              setTimeout(() => {
                  window.location.href = data.whatsapp_link;
              }, 300);

          } 

          bookingForm.reset();
          setTimeout(closeBookingModal, 1000);

        } else {
          formMessage.className = 'form-message error';
          formMessage.textContent = data.message || 'Something went wrong.';
          formMessage.style.display = 'block';
        }

      } catch (networkError) {
        console.error("Network error:", networkError);
        formMessage.className = 'form-message error';
        formMessage.textContent = 'Network error: ' + networkError.message;
        formMessage.style.display = 'block';
      }

      finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    });
  }

});
