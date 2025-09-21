
## About Project

Here is the Article Management project. This project provides Article and Category management with full CRUD operations.

## Features

1. Category Management
2. Create a category
3. Delete a category
4. View a paginated list of categories

Article Management

1. Create an article
2. Delete an article
3. View a paginated list of articles with search and filter options (via request params)
4. Attach an article to multiple categories using an array of category_ids
5. A simple Realtime notification to show every published artciles in a blade file

A simple Telegram Bot

a simple bot which can show lists of published articles

## Running the Project
Requirements

Docker

If you want realtime notifications to work in development, ensure your broadcast driver is configured in .env and update your .env file with your Pusher credentials

## Steps

Navigate to the project directory and start the containers:

docker compose up -d

Run the migrations:

./vendor/bin/sail artisan migrate

(Optional) Seed the database with a sample user:

./vendor/bin/sail artisan db:seed

for using telegram bot, first call set-webhook route and then start your bot with /start command then you can see all articles by writing articles command