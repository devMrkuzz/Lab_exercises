<?php

/**
 * 1. Creates a user associative array.
 */
function createUser(string $firstName, string $lastName, string $email): array
{
    return [
        'id' => uniqid(),
        'firstName' => $firstName,
        'lastName' => $lastName,
        'email' => $email,
        'isActive' => true
    ];
}

/**
 * 2. Prints user details in a human-readable format.
 */
function displayUser(array $user): void
{
    $status = $user['isActive'] ? 'Yes' : 'No';
    echo "ID: {$user['id']}, Name: {$user['firstName']} {$user['lastName']}, ";
    echo "Email: {$user['email']}, Active: {$status}\n";
}

/**
 * 3. Deactivates a user (Passes the array by reference using &).
 */
function deactivateUser(array &$user): bool
{
    // If user is already inactive, return false
    if (!$user['isActive']) {
        return false;
    }

    // Set status to false and return true
    $user['isActive'] = false;
    return true;
}

// 4. Create several user arrays
$user1 = createUser("Mark", "Bongalbal", "mark@email.com");
$user2 = createUser("Christian", "Buhol", "chris@email.com");
$user3 = createUser("Hugh", "Vale", "hugh@email.com");

// 5. Display their details
echo "--- Initial User List ---\n";
displayUser($user1);
displayUser($user2);
displayUser($user3);
echo "\n";

// 6. Deactivate one user and display updated details
echo "Deactivating John...\n";
if (deactivateUser($user1)) {
    echo "Successfully deactivated.\n";
}
displayUser($user1);
echo "\n";

// 7. Try to deactivate the same user again
echo "Attempting to deactivate John again...\n";
$result = deactivateUser($user1);

if ($result === false) {
    echo "Action Failed: User is already inactive.\n";
} else {
    echo "Action Successful.\n";
}
