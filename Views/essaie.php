<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Panier</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-900">

  <div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Mon Panier</h1>

    <!-- PRODUIT 1 -->
    <div class="flex items-center justify-between border-b py-4">
      <div class="flex items-center gap-4">
        <img src="https://tailwindui.com/img/ecommerce-images/shopping-cart-page-01-product-01.jpg" alt="Tumbler" class="w-20 h-20 rounded" />
        <div>
          <h2 class="font-medium">Nomad Tumbler</h2>
          <p class="text-sm text-gray-500">White</p>
          <p class="text-sm text-green-600 mt-1 flex items-center">
            <svg class="h-4 w-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414L9 13.414l4.707-4.707z" clip-rule="evenodd" /></svg>
            In stock
          </p>
        </div>
      </div>
      <div class="flex items-center gap-4">
        <select class="border rounded px-2 py-1">
          <option>1</option>
          <option selected>2</option>
          <option>3</option>
        </select>
        <p class="font-medium">$35.00</p>
        <button class="text-sm text-purple-600 hover:underline">Remove</button>
      </div>
    </div>

    <!-- PRODUIT 2 -->
    <div class="flex items-center justify-between border-b py-4">
      <div class="flex items-center gap-4">
        <img src="https://tailwindui.com/img/ecommerce-images/shopping-cart-page-01-product-02.jpg" alt="T-shirt Sienna" class="w-20 h-20 rounded" />
        <div>
          <h2 class="font-medium">Basic Tee</h2>
          <p class="text-sm text-gray-500">Sienna, Large</p>
          <p class="text-sm text-green-600 mt-1 flex items-center">
            <svg class="h-4 w-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414L9 13.414l4.707-4.707z" clip-rule="evenodd" /></svg>
            In stock
          </p>
        </div>
      </div>
      <div class="flex items-center gap-4">
        <select class="border rounded px-2 py-1">
          <option selected>1</option>
          <option>2</option>
          <option>3</option>
        </select>
        <p class="font-medium">$32.00</p>
        <button class="text-sm text-purple-600 hover:underline">Remove</button>
      </div>
    </div>

    <!-- PRODUIT 3 -->
    <div class="flex items-center justify-between border-b py-4">
      <div class="flex items-center gap-4">
        <img src="https://tailwindui.com/img/ecommerce-images/shopping-cart-page-01-product-03.jpg" alt="T-shirt Noir" class="w-20 h-20 rounded" />
        <div>
          <h2 class="font-medium">Basic Tee</h2>
          <p class="text-sm text-gray-500">Black, Large</p>
          <p class="text-sm text-gray-500 mt-1 flex items-center">
            <svg class="h-4 w-4 text-gray-400 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3 3a3 3 0 00-6 0h6z" clip-rule="evenodd" /></svg>
            Ships in 3–4 weeks
          </p>
        </div>
      </div>
      <div class="flex items-center gap-4">
        <select class="border rounded px-2 py-1">
          <option selected>1</option>
          <option>2</option>
          <option>3</option>
        </select>
        <p class="font-medium">$32.00</p>
        <button class="text-sm text-purple-600 hover:underline">Remove</button>
      </div>
    </div>

  </div>
</body>
</html>
