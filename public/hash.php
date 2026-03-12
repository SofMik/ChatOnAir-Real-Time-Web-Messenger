<?php
echo "Alice: " . password_hash("Alicepass", PASSWORD_BCRYPT) . "<br>";
echo "John: " . password_hash("Johnpass", PASSWORD_BCRYPT) . "<br>";
echo "Emma: " . password_hash("Emmapass", PASSWORD_BCRYPT) . "<br>";
