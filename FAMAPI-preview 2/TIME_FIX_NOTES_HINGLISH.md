# Time (IST) fix — v1.2.1

Problem: server ka default timezone (UTC) use ho raha tha, aur browser naive time ko apni device timezone maan leta tha -> history mein galat time.

Fix:
1. config.php: PHP + MySQL dono IST (+05:30) par lock.
2. dashboard.php / admin.php: server time ko explicitly IST parse + print (seconds ke saath). Kisi bhi device pe same exact time.
3. api.php: "Today" stats wali query mein date compare bug fix (dd-mm-yyyy vs yyyy-mm-dd).
4. time-check.php: verify karne ke liye. Check ke baad DELETE karo.
5. FIX_OLD_TIMES.sql: purane records ke liye optional, ek baar.
6. .htaccess: .env / .sql / .md / .log web se block.
7. Fonts ko generic fallback, logo 326KB -> 60KB.
