<section class="faq-section">
  <div class="container">
    <h2 class="faq-heading">FAQ</h2>
    <p class="faq-subheading">Find answers to common questions about our store and products</p>

    <div class="faq-list">
      <div class="faq-item">
        <div class="faq-question">
          <span>How do you ensure product freshness?</span>
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          We source our groceries from trusted suppliers and carefully manage storage and delivery to maintain the highest quality and freshness for every order.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Can I schedule a delivery?</span>
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Yes, you can choose a delivery time during checkout or by contacting our support team.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Do you offer organic or specialty products?</span>
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Yes, we have a selection of organic and specialty products available in our store.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>What if an item is out of stock?</span>
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          We notify customers when items are out of stock and suggest alternatives where possible.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Can I order in bulk or for wholesale?</span>
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Yes, please contact our sales team for bulk or wholesale orders.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>How do I track my order?</span>
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Tracking information will be sent via email once your order is shipped. You can also track it in your account.
        </div>
      </div>
    </div>
  </div>
</section>

<style>

</style>

<script>
const faqItems = document.querySelectorAll('.faq-item');

faqItems.forEach(item => {
  const question = item.querySelector('.faq-question');
  question.addEventListener('click', () => {
    // Close other items
    faqItems.forEach(i => {
      if(i !== item) i.classList.remove('active');
    });
    // Toggle current item
    item.classList.toggle('active');
    // Change icon
    const icon = item.querySelector('.faq-icon');
    icon.textContent = item.classList.contains('active') ? '−' : '+';
  });
});
</script>
