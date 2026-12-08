<!DOCTYPE html>
<html lang="az">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tapşırıqlar')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, sans-serif;
            background: #f4f5f7;
            margin: 0;
            color: #1f2937;
        }

        .container {
            max-width: 560px;
            margin: 48px auto;
            padding: 0 16px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
        }

        h1 {
            margin: 0 0 20px;
            font-size: 22px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font: inherit;
        }

        input:focus,
        textarea:focus {
            outline: 2px solid #2563eb;
            border-color: transparent;
        }

        .field {
            margin-bottom: 16px;
        }

        .error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 4px;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        button {
            background: #2563eb;
            color: #fff;
            border: 0;
            padding: 10px 18px;
            border-radius: 6px;
            font: inherit;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .container {
            max-width: 820px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
        }

        .btn {
            background: #2563eb;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        th {
            font-size: 14px;
            color: #6b7280;
        }

        .badge {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 13px;
        }

        .badge.done {
            background: #dcfce7;
            color: #166534;
        }

        .badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .empty {
            color: #6b7280;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            white-space: nowrap;
        }

        .actions form {
            margin: 0;
        }

        .btn-small {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            background: #e5e7eb;
            color: #1f2937;
            border: 0;
            cursor: pointer;
        }

        .btn-small:hover {
            background: #d1d5db;
        }

        .btn-small.danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-small.danger:hover {
            background: #fecaca;
        }

        .filters {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .filters a {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 14px;
            text-decoration: none;
            background: #e5e7eb;
            color: #1f2937;
        }

        .filters a:hover {
            background: #d1d5db;
        }

        .filters a.active {
            background: #2563eb;
            color: #fff;
        }

        .done-text {
            text-decoration: line-through;
            color: #9ca3af;
        }

        .search {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .search input[type="text"] {
            flex: 1;
            min-width: 180px;
        }

        .search select {
            width: auto;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font: inherit;
            background: #fff;
        }

        .pager {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pager .total {
            color: #6b7280;
            font-size: 14px;
        }

        .pagination {
            display: flex;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            background: #e5e7eb;
            color: #1f2937;
        }

        .pagination li a:hover {
            background: #d1d5db;
        }

        .pagination li.active span {
            background: #2563eb;
            color: #fff;
        }

        .pagination li.disabled span {
            opacity: .5;
        }
    </style>
</head>

<body>
    <div class="container">
        @yield('content')
    </div>
</body>

</html>
