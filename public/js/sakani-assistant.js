// مساعد سكني: واجهة شات خفيفة، والفهم والبحث كلهم في السيرفر
(function () {
  var root = document.getElementById('skAssistant');
  if (!root) return;

  var launch = document.getElementById('skAssistantLaunch');
  var panel = document.getElementById('skAssistantPanel');
  var messages = document.getElementById('skAssistantMessages');
  var suggestionsBox = document.getElementById('skAssistantSuggestions');
  var form = document.getElementById('skAssistantForm');
  var input = document.getElementById('skAssistantInput');
  var token = form.querySelector('input[name="_token"]').value;
  var greeted = false;
  var busy = false;

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (text != null) node.textContent = text;
    return node;
  }

  function scrollDown() { messages.scrollTop = messages.scrollHeight; }

  function addMessage(text, who) {
    var bubble = el('div', 'sk-asst-msg sk-asst-msg--' + who, text);
    messages.appendChild(bubble);
    scrollDown();
    return bubble;
  }

  function addCards(items, isService) {
    if (!items || !items.length) return;
    var box = el('div', 'sk-asst-cards');
    items.forEach(function (item) {
      var card = el('a', 'sk-asst-card');
      card.href = item.url;
      if (item.image) {
        var img = document.createElement('img');
        img.src = item.image;
        img.alt = item.title || '';
        img.loading = 'lazy';
        card.appendChild(img);
      } else {
        var noimg = el('span', 'noimg');
        noimg.appendChild(el('i', isService ? 'fa-solid fa-store' : 'fa-solid fa-house'));
        card.appendChild(noimg);
      }
      var body = el('div', 'sk-asst-card-body');
      body.appendChild(el('strong', '', item.title));
      if (item.location) body.appendChild(el('p', 'loc', item.location));
      if (item.price_label) body.appendChild(el('span', 'price', item.price_label));
      if (item.tags && item.tags.length) {
        var tags = el('ul', 'sk-asst-tags');
        item.tags.forEach(function (tag) { tags.appendChild(el('li', '', tag)); });
        body.appendChild(tags);
      }
      if (item.reason) body.appendChild(el('span', 'reason', item.reason));
      card.appendChild(body);
      box.appendChild(card);
    });
    messages.appendChild(box);
    scrollDown();
  }

  function setSuggestions(list) {
    suggestionsBox.innerHTML = '';
    (list || []).forEach(function (text) {
      var button = el('button', '', text);
      button.type = 'button';
      button.addEventListener('click', function () { send(text); });
      suggestionsBox.appendChild(button);
    });
  }

  function greet() {
    if (greeted) return;
    greeted = true;
    addMessage('أهلًا بيك في سكني. قولي بتدور على إيه زي ما بتتكلم عادي، زي شقة بنات مفروشة في حدود ألفين جنيه، وأنا أدور لك في السكن الموجود فعلًا.', 'bot');
    setSuggestions(['شقة بنات مفروشة في حدود ألفين جنيه', 'غرفة شباب أقل من ألف وخمسمية', 'إيه الخدمات الموجودة؟']);
  }

  function toggle(open) {
    panel.hidden = !open;
    launch.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { greet(); input.focus(); }
  }

  function send(text) {
    text = (text || '').trim();
    if (!text || busy) return;
    busy = true;
    form.querySelector('button[type="submit"]').disabled = true;
    setSuggestions([]);
    addMessage(text, 'user');
    input.value = '';

    var typing = el('div', 'sk-asst-msg sk-asst-msg--bot sk-asst-typing');
    typing.setAttribute('aria-label', 'المساعد بيدور');
    typing.append(el('span'), el('span'), el('span'));
    messages.appendChild(typing);
    scrollDown();

    fetch(root.dataset.messageUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token
      },
      body: JSON.stringify({ message: text })
    })
      .then(function (response) {
        if (!response.ok) throw new Error(response.status);
        return response.json();
      })
      .then(function (data) {
        typing.remove();
        addMessage(data.reply, 'bot');
        addCards(data.cards, false);
        addCards(data.services, true);
        setSuggestions(data.suggestions);
      })
      .catch(function () {
        typing.remove();
        addMessage('حصلت مشكلة وأنا بدور. جرّب تاني كمان شوية، أو شوف السكن كله من صفحة السكن.', 'bot');
      })
      .finally(function () {
        busy = false;
        form.querySelector('button[type="submit"]').disabled = false;
        input.focus();
      });
  }

  launch.addEventListener('click', function () { toggle(panel.hidden); });
  document.getElementById('skAssistantClose').addEventListener('click', function () {
    toggle(false);
    launch.focus();
  });
  document.getElementById('skAssistantClear').addEventListener('click', function () {
    fetch(root.dataset.clearUrl, {
      method: 'DELETE',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
    }).finally(function () {
      messages.innerHTML = '';
      greeted = false;
      greet();
      input.focus();
    });
  });
  form.addEventListener('submit', function (event) {
    event.preventDefault();
    send(input.value);
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !panel.hidden) toggle(false);
  });
})();
