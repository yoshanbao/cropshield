<?php

namespace Database\Seeders;

use App\Models\Condition;
use App\Models\CropCase;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Published passwords belong only to local, clearly marked demo users.
        $accounts = [
            ['worker-1', 'Demo worker 1', 'worker-1@demo.cropshield.local', 'worker', 'WorkerDemo123!'],
            ['worker-2', 'Demo worker 2', 'worker-2@demo.cropshield.local', 'worker', 'WorkerDemo123!'],
            ['owner', 'Demo farm owner', 'owner@demo.cropshield.local', 'owner', 'OwnerDemo123!'],
            ['admin', 'Demo administrator', 'admin@demo.cropshield.local', 'admin', 'AdminDemo123!'],
        ];
        foreach ($accounts as [$id, $name, $email, $role, $password]) {
            $existing = User::find($id);
            if ($existing && ! $existing->is_demo) {
                throw new RuntimeException('A demo ID belongs to a real account. No password was changed.');
            }
            User::unguarded(fn () => User::updateOrCreate(['id' => $id], ['name' => $name, 'email' => $email, 'role' => $role, 'password' => Hash::make($password), 'active' => true, 'is_demo' => true]));
        }
        foreach (json_decode(file_get_contents(database_path('data/conditions.json')), true) as $entry) {
            $entry['reviewed_on'] = $entry['reviewed_on'] ?: null;
            Condition::firstOrCreate(['id' => $entry['id']], $entry);
        }
        $samples = [
            ['CS-DEMO-CORN-001', 'Corn', 'Corn Plot A', 'worker-1', 'monitoring', 0, 'Small reddish-brown raised spots on the leaf.', 'corn-rust'],
            ['CS-DEMO-EGGPLANT-001', 'Eggplant', 'Eggplant Row 2', 'worker-2', 'open', -1, 'Irregular pale spots with gray-brown centers on lower leaves.', 'eggplant-cercospora'],
            ['CS-DEMO-CORN-002', 'Corn', 'Corn Plot B', 'worker-1', 'monitoring', 2, 'Pale marks on lower leaves.', null],
            ['CS-DEMO-EGGPLANT-002', 'Eggplant', 'Eggplant Row 4', 'owner', 'closed', 0, 'Leaf curling observed.', null],
            ['CS-DEMO-EGGPLANT-003', 'Eggplant', 'Eggplant Row 6', 'worker-2', 'monitoring', 1, 'Pale patches on lower leaves.', null],
        ];
        foreach ($samples as [$id, $crop, $area, $userId, $status, $offset, $symptoms, $conditionId]) {
            if (CropCase::find($id)) {
                continue;
            }
            $screening = ['state' => $conditionId ? 'MATCHED' : 'NOT_SCREENED', 'demo' => true, 'observations' => ['Simulated practice record. This is not a confirmed diagnosis.']];
            if ($conditionId) {
                $screening['guidance'] = Condition::findOrFail($conditionId)->only(['id', 'name', 'crop', 'kind', 'cues', 'care', 'prevention', 'source', 'source_url', 'version', 'limitations']);
            }
            $case = CropCase::create(['id' => $id, 'user_id' => $userId, 'crop' => $crop, 'area' => $area, 'sample_label' => 'Plant 01', 'observed_on' => today()->subDays(5), 'status' => $status, 'next_follow_up' => $status === 'closed' ? null : today()->addDays($offset), 'screening' => $screening, 'sample' => true]);
            $sample = $conditionId ? config('cropshield.demo_samples')[$crop] : null;
            $case->observations()->create(['user_id' => $userId, 'observed_on' => today()->subDays(5), 'symptoms' => $symptoms, 'actions' => 'Initial practice observation recorded.', 'reported_change' => 'Not yet assessed', 'sample_photo' => $sample['first'] ?? null]);
            if ($sample) {
                $case->observations()->create(['user_id' => $userId, 'observed_on' => today()->subDays(2), 'symptoms' => 'Spots still visible. No new affected leaves observed in this sample.', 'actions' => 'Recorded the same marked plant for comparison.', 'reported_change' => 'Unchanged', 'sample_photo' => $sample['later']]);
            }
            if ($status === 'closed') {
                $case->statusEvents()->create(['status' => 'closed', 'reason' => 'Practice observation period completed; this does not establish recovery.']);
            }
        }
    }
}
