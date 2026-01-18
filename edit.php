<?php
require_once __DIR__ . "/config.php";

$manager = new StudentManager($dataFile);

$id = (int)($_GET['id'] ?? 0);
$existingData = $manager->getStudentById($id);

if (!$existingData) {
    header("Location: index.php?msg=not_found");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $uploadDir = __DIR__ . "/uploads/";
    $imageName = $existingData['image'] ?? "profile_default.png";

    if (!empty($_FILES['image']['name'])) {

        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileType = $_FILES['image']['type'];

        if (in_array($fileType, $allowedTypes)) {

            // Delete old image (if not default)
            if ($imageName !== "profile_default.png" && file_exists($uploadDir . $imageName)) {
                unlink($uploadDir . $imageName);
            }

            $imageName = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    $data = [
        "name" => htmlspecialchars($_POST['name']),
        "email" => htmlspecialchars($_POST['email']),
        "phone" => htmlspecialchars($_POST['phone']),
        "status" => htmlspecialchars($_POST['status']),
        "image" => $imageName
    ];

    if ($manager->update($id, $data)) {
        header("Location: profile.php?id=" . $id);
    } else {
        header("Location: index.php?msg=error");
    }
    exit;
}


?>
<!DOCTYPE html>
<html lang="en" class="h-full ">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Student | Student.io</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: "Inter", sans-serif;
      }
    </style>
  </head>
  <body class="h-full ">
    <div class="min-h-full flex flex-col">
      <nav class="bg-indigo-600 pb-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <span class="text-white font-bold text-xl tracking-tight"
                  ><?php echo $siteName;?> </span
                >
              </div>
            </div>
            <div class="hidden md:block">
              <div class="ml-4 flex items-center md:ml-6 text-white">
                 [ <?php echo $author;?> ]
              </div>
            </div>
          </div>
        </div>
        <header class="py-10">
          <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-white" style="text-align:center;">
              Update Student Information
            </h1>
          </div>
        </header>
      </nav>

      <main class="-mt-32">
        <div class="mx-auto max-w-3xl px-4 pb-12 sm:px-6 lg:px-8">
          <form method="post" action="" enctype="multipart/form-data"
            class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl md:col-span-2"
          >

          <input name="id" value="<?=htmlspecialchars($existingData['id'])?>" type="hidden">
            <div class="px-4 py-6 sm:p-8">
              <div class="mb-8">
                <h2 class="text-base font-semibold leading-7 text-gray-900">
                  Student Information
                </h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">
                  Update the student's personal details and enrollment status.
                </p>
              </div>

              <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                <div class="sm:col-span-3">
                  <label
                    for="name"
                    class="block text-sm font-medium leading-6 text-gray-900"
                    >Name</label
                  >
                  <div class="mt-2">
                    <input
                      type="text"
                      name="name"
                      id="name"
                      autocomplete="name"
                      value="<?=htmlspecialchars($existingData['name'])?>"
                      
                      class="block w-full rounded-md border-0 p-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 sm:text-sm sm:leading-6 outline-none focus:ring-1 focus:ring-indigo-600"
                    />
                  </div>
                </div>

                <div class="sm:col-span-3">
                  <label
                    for="email"
                    class="block text-sm font-medium leading-6 text-gray-900"
                    >Email address</label
                  >
                  <div class="mt-2">
                    <input
                      id="email"
                      name="email"
                      type="email"
                      autocomplete="email"
                      value="<?=htmlspecialchars($existingData['email'])?>"
                      class="block w-full rounded-md border-0 p-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 sm:text-sm sm:leading-6 outline-none focus:ring-1 focus:ring-indigo-600"
                    />
                  </div>
                </div>

                <div class="sm:col-span-3">
                  <label
                    for="phone"
                    class="block text-sm font-medium leading-6 text-gray-900"
                    >Phone Number</label
                  >
                  <div class="mt-2">
                    <input
                      type="tel"
                      name="phone"
                      id="phone"
                      autocomplete="tel"
                      value="<?=htmlspecialchars($existingData['phone'])?>"
                      class="block w-full rounded-md border-0 p-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 sm:text-sm sm:leading-6 outline-none focus:ring-1 focus:ring-indigo-600"
                    />
                  </div>
                </div>

                <div class="sm:col-span-3">
                  <label
                    for="status"
                    class="block text-sm font-medium leading-6 text-gray-900"
                    >Enrollment Status</label
                  >
                  <div class="mt-2">
                    <select
                      id="status"
                      name="status"
                      class="block w-full rounded-md border-0 p-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 sm:max-w-xs sm:text-sm sm:leading-6 outline-none focus:ring-1 focus:ring-indigo-600"
                    >
                      <option value="">Select Status</option>
                        <?php
                        $statuses = ["Active", "On Leave", "Graduated", "Inactive"];
                        foreach ($statuses as $st) {
                            $selected = (($existingData['status'] ?? '') === $st) ? 'selected' : '';
                            echo "<option value=\"" . htmlspecialchars($st) . "\" $selected>$st</option>";
                        }
                        ?>
                    </select>
                  </div>
                </div>


                <div class="sm:col-span-3">
                  <label class="block text-sm font-medium text-gray-900">
                    Profile Picture
                  </label>
                  <div class="mt-2 flex items-center gap-4">
                    <img 
                      src="uploads/<?= htmlspecialchars($existingData['image'] ?? 'profile_default.png') ?>" 
                      class="w-16 h-16 rounded-full border object-cover"
                    />
                    <input
                      type="file"
                      name="image"
                      accept="image/*"
                      class="block w-full text-sm text-gray-500"
                    />
                  </div>
                </div>

              </div>
            </div>

            <div
              class="flex items-center justify-end gap-x-6 border-t border-gray-900/10 px-4 py-4 sm:px-8 bg-gray-50 rounded-b-xl"
            >
              <a
                href="index.php"
                class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-700"
                >Cancel</a
              >
              <button
                type="submit"
                class="rounded-md bg-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
              >
                Save Changes
              </button>
            </div>
          </form>
        </div>
      </main>
      <footer class="bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p class="text-center text-sm text-gray-500">
            &copy; <?=date("Y");?> Student Management System.
          </p>
        </div>
      </footer>
    </div>
  </body>
</html>
