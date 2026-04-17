## Question 3

This feature allows marking an announcement as read for a specific customer.

### Endpoint

/mark-read

---

### How to use

1. Open: /mark-read
2. Enter:

   * Announcement ID
   * Customer ID
3. Click submit

---

### Implementation

* Created form with numeric input fields
* Used Laravel controller to handle submission
* Used Eloquent ORM (`syncWithoutDetaching`) to update pivot table
* Stored read timestamp using `read_at`

---

### Validation

* Ensured announcement and customer IDs exist in database
* Displayed success/error messages for user feedback
