<?php
require_once __DIR__ . "/config.php";

$manager = new StudentManager($dataFile);

// Get student ID from URL: profile.php?id=1
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

$student = $manager->getStudentById($id);

if (!$student) {
    header("Location: index.php?msg=not_found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Profile | <?= htmlspecialchars($student['name']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body { font-family: "Inter", sans-serif; }
  </style>
</head>

<body class="h-full">
<div class="min-h-full flex flex-col">

<!-- NAVBAR (Same style as your project) -->
<nav class="bg-indigo-600 pb-32">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 items-center justify-between">
      <div class="flex items-center">
        <span class="text-white font-bold text-xl tracking-tight">
          <?= $siteName; ?>
        </span>
      </div>
      <div class="hidden md:block text-white">
        [ <?= $author; ?> ]
      </div>
    </div>
  </div>

  <header class="py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-3xl font-bold tracking-tight text-white text-center">
        Student Profile
      </h1>
    </div>
  </header>
</nav>

<main class="-mt-32">
  <div class="mx-auto max-w-3xl px-4 pb-12 sm:px-6 lg:px-8">

    <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl p-8">

      <!-- PROFILE HEADER -->
      <div class="flex items-center gap-6 mb-8">
        <!-- PROFILE PICTURE -->
        <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden border">
          <img 
            src="uploads/<?= htmlspecialchars($student['image'] ?? 'profile_default.png') ?>"
            class="w-full h-full object-cover"
          />
        </div>

        <div>
          <h2 class="text-xl font-semibold text-gray-900">
            <?= htmlspecialchars($student['name']) ?>
          </h2>
          <p class="text-sm text-gray-500">Student ID: <?= htmlspecialchars($student['id']) ?></p>
        </div>
      </div>

      <hr class="mb-6">

      <!-- PROFILE DETAILS GRID -->
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

        <div>
          <label class="block text-sm font-medium text-gray-700">Student ID</label>
          <p class="mt-1 text-gray-900"><?= htmlspecialchars($student['id']) ?></p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Name</label>
          <p class="mt-1 text-gray-900"><?= htmlspecialchars($student['name']) ?></p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <p class="mt-1 text-gray-900"><?= htmlspecialchars($student['email']) ?></p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Phone</label>
          <p class="mt-1 text-gray-900"><?= htmlspecialchars($student['phone']) ?></p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <p class="mt-1 text-gray-900 font-semibold">
            <?= htmlspecialchars($student['status']) ?>
          </p>
        </div>

      </div>

      <!-- ACTION BUTTONS -->
      <div class="mt-8 flex justify-end gap-4">
        <a href="index.php"
           class="px-4 py-2 text-sm font-semibold text-gray-900 hover:text-gray-700">
          Back to Dashboard
        </a>

        <a href="edit.php?id=<?= $student['id'] ?>"
           class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
          Edit Profile
        </a>
      </div>

    </div>
  </div>
</main>

<footer class="bg-white border-t border-gray-200 py-6 mt-auto">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="text-center text-sm text-gray-500">
      &copy; <?= date("Y"); ?> Student Management System.
    </p>
  </div>
</footer>

</div>
</body>
</html>
