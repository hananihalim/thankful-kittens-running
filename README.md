## Question 2

This feature displays all unread announcements for a specific customer using Laravel Eloquent ORM.

### Endpoint

/customer/1/unread

---

### Implementation

* Used Eloquent ORM (no raw SQL)
* Implemented `whereDoesntHave()` to filter unread announcements
* Established many-to-many relationship between customers and announcements

---

### Generated SQL Query

```sql
select * from `announcements`
where not exists (
    select * from `customers`
    inner join `announcement_customer`
        on `customers`.`id` = `announcement_customer`.`customer_id`
    where `announcements`.`id` = `announcement_customer`.`announcement_id`
    and `customer_id` = 1
    and `read_at` is not null
)
```
