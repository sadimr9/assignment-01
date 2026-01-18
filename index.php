<?php
require_once __DIR__ . "/config.php";

$manager = new StudentManager($dataFile);
$students = $manager->getAllStudents();

if (isset($_GET['delete'])) {
    $id = (int)($_GET['id'] ?? 0);

    if ($manager->delete($id)) {
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?msg=not_found");
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Management System</title>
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
  <body class="h-full">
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
            <h1 class="text-3xl font-bold tracking-tight text-white">
              Student - Dashboard
            </h1>
          </div>
        </header>
      </nav>

      <main class="-mt-32">
        <div class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8">
          <div class="rounded-lg bg-white px-5 py-6 shadow sm:px-6">
            <div class="sm:flex sm:items-center mb-8">
              <div class="sm:flex-auto">
                <p class="mt-2 text-sm text-gray-700">
                  A list of all students currently enrolled including their name
                  and email address.
                </p>
              </div>
              <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <a
                  href="create.php"
                  class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                  Add Student
                </a>
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-300">
                <thead>
                  <tr>
                    <th
                      scope="col"
                      class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0"
                    >
                      Student
                    </th>
                    <th
                      scope="col"
                      class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"
                    >
                      Email
                    </th>
                    <th
                      scope="col"
                      class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"
                    >
                      Phone
                    </th>
                    <th
                      scope="col"
                      class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"
                    >
                      Status
                    </th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                      <span class="sr-only">Actions</span>
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                
                <?php foreach ($students as $student): 
                  $c = "";
                 $cl = ($student["status"] == "Active") ? $c .= "green": $c .= "yellow";
                  ?>
                <tr>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                        <div class="flex items-center gap-3">
                          <img 
                            src="uploads/<?= htmlspecialchars($student['image'] ?? 'profile_default.png') ?>"
                            class="w-10 h-10 rounded-full object-cover border"
                            alt="Profile"
                          />
                          <span><?= htmlspecialchars($student['name']) ?></span>
                        </div>  
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500"><?= htmlspecialchars($student['email']) ?></td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500"><?= htmlspecialchars($student['phone']) ?></td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500"><span
                        class="inline-flex items-center rounded-md bg-<?=$cl;?>-50 px-2 py-1 text-xs font-medium text-<?=$cl;?>-700 ring-1 ring-inset ring-<?=$cl;?>-600/20"
                        > <?=htmlspecialchars($student['status'])?></span
                      ></td>
                    <td style="text-align:right;" >

                      <a href="profile.php?id=<?= $student['id'] ?>"
                        class="text-indigo-600 hover:text-indigo-900 mr-4" style="color: green;"
                        >Profile View</a> 

                        <a href="edit.php?id=<?= $student['id'] ?>"
                        class="text-indigo-600 hover:text-indigo-900 mr-4"
                        >Edit</a> 


                        <a href="index.php?delete=do&id=<?= $student['id'] ?>"
                        class="text-red-600 hover:text-red-900"
                        >Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                </tbody>
              </table>

              
            </div>
          </div>
                <?php if ($message): ?>
                 <p><?php echo htmlspecialchars($message); ?></p>
                 <?php endif; ?>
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
