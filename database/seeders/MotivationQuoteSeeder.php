<?php

namespace Database\Seeders;

use App\Models\MotivationQuote;
use Illuminate\Database\Seeder;

class MotivationQuoteSeeder extends Seeder
{
    public function run(): void
    {
        $quotes = [
            ['quote' => 'The only way to do great work is to love what you do.', 'author' => 'Steve Jobs', 'category' => 'success'],
            ['quote' => 'Believe you can and you\'re halfway there.', 'author' => 'Theodore Roosevelt', 'category' => 'confidence'],
            ['quote' => 'It does not matter how slowly you go as long as you do not stop.', 'author' => 'Confucius', 'category' => 'perseverance'],
            ['quote' => 'Success is not final, failure is not fatal: it is the courage to continue that counts.', 'author' => 'Winston Churchill', 'category' => 'success'],
            ['quote' => 'Discipline is choosing between what you want now and what you want most.', 'author' => 'Abraham Lincoln', 'category' => 'discipline'],
            ['quote' => 'Don\'t watch the clock; do what it does. Keep going.', 'author' => 'Sam Levenson', 'category' => 'productivity'],
            ['quote' => 'You miss 100% of the shots you don\'t take.', 'author' => 'Wayne Gretzky', 'category' => 'courage'],
            ['quote' => 'The future belongs to those who believe in the beauty of their dreams.', 'author' => 'Eleanor Roosevelt', 'category' => 'dreams'],
            ['quote' => 'The only limit to our realization of tomorrow will be our doubts of today.', 'author' => 'Franklin D. Roosevelt', 'category' => 'doubt'],
            ['quote' => 'Do what you can, with what you have, where you are.', 'author' => 'Theodore Roosevelt', 'category' => 'action'],
            // Add more later...
        ];

        foreach ($quotes as $quote) {
            MotivationQuote::firstOrCreate($quote);
        }
    }
}
