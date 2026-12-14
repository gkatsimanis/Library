'use strict';
/* Εμφανίζει το μήνυμα αποτελέσματος σε ένα στοιχείο HTML με το id elementId.
  Το μήνυμα εμφανίζεται με πράσινο χρώμα αν success=true, αλλιώς με κόκκινο.
  Το στοιχείο HTML πρέπει να έχει τις κλάσεις CSS is-hidden και is-light.
  Η κλάση is-hidden αφαιρείται για να εμφανιστεί το μήνυμα.
  Η κλάση is-light προσθέτει ένα ανοιχτόχρωμο φόντο στο μήνυμα.
*/ 
function showResult(elementId, message, success) {
  const node = document.getElementById(elementId);
  node.textContent = message; // Not innerHTML: avoid script injection / XSS.
  if (success) {
    node.classList.remove('is-danger', 'is-light');
    node.classList.add('is-success', 'is-light');
  } else {
    node.classList.remove('is-success', 'is-light');
    node.classList.add('is-danger', 'is-light');
  }
  node.classList.remove('is-hidden')
  
}


// Δηλώνουμε μια ασύγχρονη συνάρτηση (async), η οποία
// στέλνει δεδομένα σε ένα PHP API και επιστρέφει την απάντησή του.
// path: η διεύθυνση του PHP API (π.χ. 'api/create_account.php').
// data: ένα JavaScript object με τα δεδομένα που θέλουμε να στείλουμε.
async function postJson(path, data) {
  // Εκτελούμε HTTP request προς τη διεύθυνση path.
  // Η fetch() επιστρέφει ένα Promise.
  // Το await περιμένει να ληφθεί η HTTP απάντηση από τον server.
  const response = await fetch(path, {
    // Ορίζουμε τη μέθοδο HTTP POST για αποστολή δεδομένων.
    method: 'POST',
     // Ενημερώνουμε τον server ότι το σώμα του request περιέχει JSON.
    headers: { 'Content-Type': 'application/json' },
    // Μετατρέπουμε το JavaScript object σε JSON string,
    // ώστε να μπορεί να σταλεί στο HTTP request body.
    body: JSON.stringify(data),
    // Ζητάμε να μη χρησιμοποιηθεί η HTTP cache
    // για την αποθήκευση ή επαναχρησιμοποίηση της απάντησης.
    cache: 'no-store',
    credentials: 'same-origin' // Ο browser στέλνει/δέχεται το session cookie στο ίδιο origin.
  }); // Ολοκλήρωση των ρυθμίσεων της fetch().

  // Διαβάζουμε το σώμα της HTTP απάντησης.
  // Η response.json() μετατρέπει το JSON σε JavaScript object.
  // Το await περιμένει να ολοκληρωθεί η ανάγνωση και μετατροπή.
  const payload = await response.json();
   // Ελέγχουμε αν η HTTP απάντηση ή η λειτουργία του API απέτυχε.
  // response.ok: true όταν το HTTP status είναι 200–299 (Δεν είναι το πεδίο ok του μηνύματος που επιστρέφουμε).
  // payload.ok: πεδίο που έχει ορίσει το δικό μας PHP API
  // και δηλώνει αν η λειτουργία ολοκληρώθηκε επιτυχώς.
  // Ο τελεστής || σημαίνει OR (λογικό Ή).
  // Ο τελεστής ! σημαίνει NOT (λογική άρνηση).
  if (!response.ok || !payload.ok) {
    throw new Error(payload.message || `HTTP ${response.status}`);
  }
  return payload;
}

/* Προσθέτει έναν ακροατή συμβάντων (event listener) στη φόρμα με id 'register-form'.
  Όταν η φόρμα υποβληθεί, η συνάρτηση ακροατή εκτελείται.
  Η συνάρτηση είναι ασύγχρονη (async) και χρησιμοποιεί await για να περιμένει την ολοκλήρωση των ασύγχρονων λειτουργιών.
  Αποτρέπει την προεπιλεγμένη συμπεριφορά της φόρμας (reload της σελίδας).
  Συλλέγει τα δεδομένα της φόρμας σε ένα αντικείμενο JavaScript.
  Απενεργοποιεί το κουμπί υποβολής για να αποτρέψει πολλαπλές υποβολές.
  Στέλνει τα δεδομένα στο API 'api/create_account.php' με τη συνάρτηση postJson().
  Εμφανίζει το αποτέλεσμα στο στοιχείο με id 'register-result'.
  Ενεργοποιεί ξανά το κουμπί υποβολής μετά την ολοκλήρωση της λειτουργίας, είτε επιτυχώς είτε με σφάλμα.
*/
document.getElementById('register-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = document.getElementById('register-button');
  const data = Object.fromEntries(new FormData(event.currentTarget));
  button.disabled = true;
  try {
    const result = await postJson('api/create_account.php', data);
    if (result.ok === true) {
      const message = result.message + "ID=" + result.data.id;
      showResult('register-result', message, true);
    } else {
      const message = result.message;
      showResult('register-result', message, false);
    }
  } catch (error) {
    showResult('register-result', `Αποτυχία: ${error.message}`, false);
  } finally {
    button.disabled = false;
  }
});

/* Προσθέτει έναν ακροατή συμβάντων (event listener) στη φόρμα με id 'login-form'.
  Όταν η φόρμα υποβληθεί, η συνάρτηση ακροατή εκτελείται.
  Η συνάρτηση είναι ασύγχρονη (async) και χρησιμοποιεί await για να περιμένει την ολοκλήρωση των ασύγχρονων λειτουργιών.
  Αποτρέπει την προεπιλεγμένη συμπεριφορά της φόρμας (reload της σελίδας).
  Συλλέγει τα δεδομένα της φόρμας σε ένα αντικείμενο JavaScript.
  Στέλνει τα δεδομένα στο API 'api/login.php' με τη συνάρτηση postJson().
  Εμφανίζει το αποτέλεσμα στο στοιχείο με id 'login-result'.
  Αν η σύνδεση είναι επιτυχής, ανακατευθύνει τον χρήστη στη διεύθυνση που επιστρέφει το API.
*/
document.getElementById('login-form').addEventListener('submit', async (event) => {
  /* Σταματα την default συμπεριφορά του submit, δηλαδή να μην κάνει reload τη σελίδα. */
  event.preventDefault();
  /* Δημιουργεί ένα αντικείμενο FormData από τη φόρμα που υπέβαλε το event. 
  Το FormData περιέχει τα δεδομένα της φόρμας σε μορφή ζευγών κλειδιού-τιμής. 
  Στη συνέχεια, η Object.fromEntries() μετατρέπει αυτά τα ζευγάρια σε ένα απλό JavaScript object, 
  όπου τα ονόματα των πεδίων της φόρμας γίνονται τα κλειδιά του αντικειμένου και οι τιμές τους γίνονται οι αντίστοιχες τιμές του αντικειμένου. */
  const data = Object.fromEntries(new FormData(event.currentTarget));
  try {
    // Στέλνει τα δεδομένα στο API 'api/login.php' και περιμένει την απάντηση.
    const result = await postJson('api/login.php', data);
    /* Τι θα λάβει η JavaScript. Για έναν χρήστη με ρόλο admin:
                {
                "ok": true,
                "message": "Επιτυχής σύνδεση.",
                "data": {
                    "full_name": "Γιώργος Παπαδόπουλος",
                    "role": "admin",
                    "redirect": "admin/users.php"
                }
            } 
    Η PHP δεν πραγματοποιεί η ίδια την ανακατεύθυνση. Απλώς επιστρέφει τη διεύθυνση στο πεδίο redirect. 
    Η JavaScript μπορεί στη συνέχεια να τη χρησιμοποιήσει:*/
    showResult('login-result', result.message, true);

    /* Η μέθοδος window.location.assign() αλλάζει τη διεύθυνση URL της τρέχουσας σελίδας και φορτώνει τη νέα σελίδα.
    Η μέθοδος αυτή προσθέτει τη νέα διεύθυνση στο ιστορικό του browser, επιτρέποντας στον χρήστη να επιστρέψει στην 
    προηγούμενη σελίδα χρησιμοποιώντας το κουμπί "Πίσω" του browser. */
    window.location.assign(result.data.redirect);
  } catch (error) {
    showResult('login-result', error.message, false);
  }
});
