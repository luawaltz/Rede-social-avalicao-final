<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <title>A Rede Social</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    >
    <style>
      body {
        background: #0d1117;
        color: #e6edf3;
        min-height: 100vh;
      }
      .auth-card {
        background: #161b22;
        border-radius: 1rem;
        border: 1px solid #30363d;
      }
      .navbar-custom {
        background: #010409;
        border-bottom: 1px solid #30363d;
      }
      .post-card {
        background: #161b22;
        border-radius: 1rem;
        border: 1px solid #30363d;
      }
      .avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
      }
      .form-control, .form-select {
        background-color: #0d1117;
        border-color: #30363d;
        color: #e6edf3;
      }
      .form-control:focus, .form-select:focus {
        background-color: #0d1117;
        border-color: #58a6ff;
        box-shadow: 0 0 0 .2rem rgba(56,139,253,.25);
        color: #e6edf3;
      }
      .btn-primary {
        background-color: #238636;
        border-color: #2ea043;
      }
      .btn-primary:hover {
        background-color: #2ea043;
        border-color: #3fb950;
      }
      a {
        color: #58a6ff;
      }
      a:hover {
        color: #79c0ff;
      }
    </style>
  </head>
  <body>
