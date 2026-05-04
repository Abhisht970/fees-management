<?php

namespace Database\Seeders;

use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use App\Models\User;
use App\Services\ReceiptNumberGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@school.test'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        $admin->syncRoles(['admin']);

        $accountant = User::firstOrCreate(
            ['email' => 'accountant@school.test'],
            ['name' => 'Accountant', 'password' => Hash::make('password')]
        );
        $accountant->syncRoles(['accountant']);

        $principal = User::firstOrCreate(
            ['email' => 'principal@school.test'],
            ['name' => 'Principal', 'password' => Hash::make('password')]
        );
        $principal->syncRoles(['principal']);

        $year = (string) Carbon::now()->year.'-'.substr((string) (Carbon::now()->year + 1), -2);

        $samples = [
            ['admission_no' => 'ADM-1001', 'name' => 'Aarav Sharma', 'class_name' => '1', 'section' => 'A', 'father_name' => 'Rahul Sharma', 'mobile_number' => '9876543210', 'fees' => 25000],
            ['admission_no' => 'ADM-1002', 'name' => 'Diya Patel', 'class_name' => '1', 'section' => 'A', 'father_name' => 'Manish Patel', 'mobile_number' => '9876543211', 'fees' => 25000],
            ['admission_no' => 'ADM-1003', 'name' => 'Vivaan Gupta', 'class_name' => '2', 'section' => 'B', 'father_name' => 'Sunil Gupta', 'mobile_number' => '9876543212', 'fees' => 28000],
            ['admission_no' => 'ADM-1004', 'name' => 'Anaya Verma', 'class_name' => '3', 'section' => 'A', 'father_name' => 'Nitin Verma', 'mobile_number' => '9876543213', 'fees' => 30000],
            ['admission_no' => 'ADM-1005', 'name' => 'Aditya Singh', 'class_name' => '5', 'section' => 'C', 'father_name' => 'Vikas Singh', 'mobile_number' => '9876543214', 'fees' => 35000],
            ['admission_no' => 'ADM-1006', 'name' => 'Saanvi Joshi', 'class_name' => '5', 'section' => 'C', 'father_name' => 'Pankaj Joshi', 'mobile_number' => '9876543215', 'fees' => 35000],
            ['admission_no' => 'ADM-1007', 'name' => 'Reyansh Mehta', 'class_name' => '8', 'section' => 'A', 'father_name' => 'Sandeep Mehta', 'mobile_number' => '9876543216', 'fees' => 42000],
            ['admission_no' => 'ADM-1008', 'name' => 'Aadhya Iyer', 'class_name' => '10', 'section' => 'B', 'father_name' => 'Rajesh Iyer', 'mobile_number' => '9876543217', 'fees' => 50000],
        ];

        $generator = app(ReceiptNumberGenerator::class);

        foreach ($samples as $i => $row) {
            $student = Student::firstOrCreate(
                ['admission_no' => $row['admission_no']],
                [
                    'name' => $row['name'],
                    'father_name' => $row['father_name'],
                    'mobile_number' => $row['mobile_number'],
                    'class_name' => $row['class_name'],
                    'section' => $row['section'],
                    'academic_year' => $year,
                    'status' => 'active',
                ]
            );

            FeeStructure::firstOrCreate(
                ['student_id' => $student->id, 'academic_year' => $year, 'status' => 'active'],
                [
                    'total_fees' => $row['fees'],
                    'fees_type' => 'yearly',
                    'frequency_count' => 1,
                    'discount_amount' => 0,
                ]
            );

            // Mix of fully paid, partial, and unpaid records.
            $paidPortion = match ($i % 4) {
                0 => 1.0,
                1 => 0.5,
                2 => 0.25,
                default => 0.0,
            };

            if ($paidPortion > 0) {
                $paidAmount = (int) round($row['fees'] * $paidPortion);

                FeePayment::firstOrCreate(
                    ['student_id' => $student->id, 'amount_paid' => $paidAmount, 'payment_mode' => 'cash'],
                    [
                        'fee_structure_id' => $student->activeFeeStructure()?->id,
                        'receipt_no' => $generator->next(),
                        'payment_date' => Carbon::now()->subDays(rand(1, 25))->toDateString(),
                        'collected_by' => $accountant->id,
                        'note' => 'Seed payment',
                        'status' => 'posted',
                    ]
                );
            }
        }
    }
}
