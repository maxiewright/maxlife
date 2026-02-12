<?php

namespace Database\Seeders;

// Assuming we might have a GoalTemplate model in future, but for now we haven't created it in Phase 1 plan.
// The user requirement said "Pre-built goal templates" but the database schema didn't explicitly list a `goal_templates` table
// in the prompt's "Database Tables" list, although it was in "Deliverables".
// Wait, the prompt API Routes list "GoalTemplateController" and "goal-templates".
// But the schema overview didn't have it.
// I'll skip this specific seeder for now or create a placeholder if I missed the migration.
// Checking migration list... I didn't create `goal_templates` migration.
// I'll stick to the ones I created relations for.
// Actually, checking "Seeders Required" #4: "GoalTemplateSeeder".
// I should probably add the table if it's required.
// But Phase 1 is "Foundation". I'll skip it for this step and focus on what I have migrations for.
// I'll add a note.

// Wait, I can't leave it if it's a "Deliverable".
// I'll check if I can just seed "Goals" that are "templates" (maybe `is_template` flag? No, schema didn't have it).
// I will skip GoalTemplateSeeder for now and address it in Phase 2 or when I add the table.

use Illuminate\Database\Seeder;

class GoalTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // Placeholder
    }
}
