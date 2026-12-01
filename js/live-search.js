// Find the search field. It only exists on the games page.
const searchInput = document.getElementById('live-search');

// Only run the rest if the field was found (on other pages it is null)
if (searchInput) {

  // After the page reloaded: put the cursor back in the search field.
  // A reload makes the field lose focus, so we leave ourselves a note first (see below).
  if (sessionStorage.getItem('refocus') === '1') {
    sessionStorage.removeItem('refocus');                  // remove the note again
    searchInput.focus();                                   // click in the field
    const end = searchInput.value.length;                  // number of letters in the field
    searchInput.setSelectionRange(end, end);               // put the cursor behind the last letter
  }

  let timer;   // remembers the countdown

  // Runs every time the text in the field changes (typing, deleting, pasting)
  searchInput.addEventListener('input', function () {
    clearTimeout(timer);                                   // cancel the previous countdown
    timer = setTimeout(function () {                       // start a new one: 300 ms
      sessionStorage.setItem('refocus', '1');              // leave a note for after the reload
      searchInput.form.submit();                           // send the form, just like pressing Enter
    }, 300);
  });
}