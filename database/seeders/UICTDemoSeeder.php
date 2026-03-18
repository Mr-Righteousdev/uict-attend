<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\LectureSession;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UICTDemoSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Roles ─────────────────────────────────────────────────
        foreach (['super_admin', 'registrar', 'coordinator'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // ── System accounts ───────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@uict.ac.ug'],
            ['name' => 'System Administrator', 'password' => Hash::make('Admin@1234'), 'is_active' => true]
        );
        $admin->syncRoles(['super_admin']);

        $registrar = User::firstOrCreate(
            ['email' => 'registrar@uict.ac.ug'],
            ['name' => 'Academic Registrar', 'password' => Hash::make('Registrar@1234'), 'is_active' => true]
        );
        $registrar->syncRoles(['registrar']);

        // ── Academic year & semesters ─────────────────────────────
        $ay = AcademicYear::firstOrCreate(
            ['name' => '2024/2025'],
            ['start_date' => '2024-08-01', 'end_date' => '2025-07-31', 'is_active' => true]
        );

        $sem1 = Semester::firstOrCreate(
            ['academic_year_id' => $ay->id, 'name' => 'Semester 1'],
            ['start_date' => '2024-08-05', 'end_date' => '2024-12-20', 'is_active' => false]
        );

        $sem2 = Semester::firstOrCreate(
            ['academic_year_id' => $ay->id, 'name' => 'Semester 2'],
            ['start_date' => '2025-01-13', 'end_date' => '2025-05-30', 'is_active' => true]
        );

        // ── Departments ───────────────────────────────────────────
        $ict = Department::firstOrCreate(['code' => 'ICT'], ['name' => 'ICT Department']);
        $mgt = Department::firstOrCreate(['code' => 'MGT'], ['name' => 'Management Department']);

        // ── Programmes ────────────────────────────────────────────
        $itb = Programme::firstOrCreate(['code' => 'ITB'], [
            'department_id' => $ict->id,
            'name' => 'Diploma in Information Technology (Business)',
            'level' => 'diploma',
            'duration_years' => 2,
            'is_active' => true,
        ]);

        $dba = Programme::firstOrCreate(['code' => 'DBA'], [
            'department_id' => $mgt->id,
            'name' => 'Diploma in Business Administration',
            'level' => 'diploma',
            'duration_years' => 2,
            'is_active' => true,
        ]);

        // Also seed the other programmes as inactive reference data
        // so the admin panel looks complete
        $otherICT = [
            ['code' => 'DCS',    'name' => 'Diploma in Computer Science',                          'duration_years' => 2],
            ['code' => 'DECE',   'name' => 'Diploma in Electronic Communication Engineering',       'duration_years' => 2],
            ['code' => 'DEEE',   'name' => 'Diploma in Electrical and Electronic Engineering',      'duration_years' => 2],
            ['code' => 'DEGDT',  'name' => 'Diploma in E-Governance & Digital Transformation',      'duration_years' => 2],
            ['code' => 'DSMA',   'name' => 'Diploma in Data Science Management & Analytics',        'duration_years' => 2],
            ['code' => 'DSE',    'name' => 'Diploma in Software Engineering',                       'duration_years' => 2],
            ['code' => 'NCICT',  'name' => 'National Certificate in Information and Communications Technology', 'duration_years' => 1],
            ['code' => 'NCEE',   'name' => 'National Certificate in Electrical and Electronics Engineering',    'duration_years' => 1],
            ['code' => 'NCST',   'name' => 'National Certificate in Computer Science and Technology',           'duration_years' => 1],
            ['code' => 'PCIM',   'name' => 'Professional Certificate in Multimedia',                'duration_years' => 1],
            ['code' => 'PCSE',   'name' => 'Professional Certificate in Software Engineering',      'duration_years' => 1],
            ['code' => 'NCEIS',  'name' => 'National Certificate in Electrical Installation Systems & Maintenance', 'duration_years' => 1],
            ['code' => 'HECE',   'name' => 'Higher Education Certificate in Education (Physical Science)', 'duration_years' => 1],
        ];

        foreach ($otherICT as $p) {
            Programme::firstOrCreate(['code' => $p['code']], [
                'department_id' => $ict->id,
                'name' => $p['name'],
                'level' => str_starts_with($p['code'], 'NC') || str_starts_with($p['code'], 'PC') || str_starts_with($p['code'], 'HE') ? 'certificate' : 'diploma',
                'duration_years' => $p['duration_years'],
                'is_active' => false,
            ]);
        }

        $otherMGT = [
            ['code' => 'DAF',   'name' => 'Diploma in Accounting and Finance',               'duration_years' => 2],
            ['code' => 'PLM',   'name' => 'Diploma in Procurement and Logistic Management',  'duration_years' => 2],
            ['code' => 'REC',   'name' => 'Diploma in Records and Archives Management',      'duration_years' => 2],
            ['code' => 'DBC',   'name' => 'Diploma in Business Computing',                   'duration_years' => 2],
            ['code' => 'DBFT',  'name' => 'Diploma in Business and Financial Technology',    'duration_years' => 2],
            ['code' => 'NCBA',  'name' => 'National Certificate in Business Administration', 'duration_years' => 1],
            ['code' => 'NCRIM', 'name' => 'National Certificate in Records and Information Management', 'duration_years' => 1],
            ['code' => 'HCEEE', 'name' => 'Higher Certificate in Education (Business)',      'duration_years' => 1],
        ];

        foreach ($otherMGT as $p) {
            Programme::firstOrCreate(['code' => $p['code']], [
                'department_id' => $mgt->id,
                'name' => $p['name'],
                'level' => str_starts_with($p['code'], 'NC') || str_starts_with($p['code'], 'HC') ? 'certificate' : 'diploma',
                'duration_years' => $p['duration_years'],
                'is_active' => false,
            ]);
        }

        // ── Course Units ──────────────────────────────────────────
        // ITB Year 1 Semester 2
        $itbUnits = [
            ['code' => 'ITB1201', 'name' => 'Introduction to Programming',          'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'ITB1202', 'name' => 'Computer Networks Fundamentals',        'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'ITB1203', 'name' => 'Database Management Systems',           'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'ITB1204', 'name' => 'Systems Analysis and Design',           'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'ITB1205', 'name' => 'ICT for Business Applications',         'year' => 1, 'sem' => 2, 'credits' => 2],
        ];

        // DBA Year 1 Semester 2
        $dbaUnits = [
            ['code' => 'DBA1201', 'name' => 'Principles of Management',              'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'DBA1202', 'name' => 'Business Communication Skills',         'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'DBA1203', 'name' => 'Introduction to Accounting',            'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'DBA1204', 'name' => 'Business Law and Ethics',               'year' => 1, 'sem' => 2, 'credits' => 3],
            ['code' => 'DBA1205', 'name' => 'Organisational Behaviour',              'year' => 1, 'sem' => 2, 'credits' => 2],
        ];

        // Cross-cutting units (belong to ITB, shared with DBA)
        $crossUnits = [
            ['code' => 'GEN1201', 'name' => 'Entrepreneurship & Innovation',         'year' => 1, 'sem' => 2, 'credits' => 2],
            ['code' => 'GEN1202', 'name' => 'Communication and Study Skills',        'year' => 1, 'sem' => 2, 'credits' => 2],
        ];

        $createdITBUnits = [];
        $createdDBAUnits = [];
        $createdCrossUnits = [];

        foreach ($itbUnits as $u) {
            $unit = CourseUnit::firstOrCreate(['code' => $u['code']], [
                'programme_id' => $itb->id,
                'name' => $u['name'],
                'year_of_study' => $u['year'],
                'semester_number' => $u['sem'],
                'credit_units' => $u['credits'],
                'is_cross_cutting' => false,
                'is_active' => true,
            ]);
            $createdITBUnits[] = $unit;
        }

        foreach ($dbaUnits as $u) {
            $unit = CourseUnit::firstOrCreate(['code' => $u['code']], [
                'programme_id' => $dba->id,
                'name' => $u['name'],
                'year_of_study' => $u['year'],
                'semester_number' => $u['sem'],
                'credit_units' => $u['credits'],
                'is_cross_cutting' => false,
                'is_active' => true,
            ]);
            $createdDBAUnits[] = $unit;
        }

        foreach ($crossUnits as $u) {
            $unit = CourseUnit::firstOrCreate(['code' => $u['code']], [
                'programme_id' => $itb->id,       // Owned by ITB
                'name' => $u['name'],
                'year_of_study' => $u['year'],
                'semester_number' => $u['sem'],
                'credit_units' => $u['credits'],
                'is_cross_cutting' => true,
                'is_active' => true,
            ]);
            // Link to DBA as cross-cutting
            $unit->crossCuttingProgrammes()->syncWithoutDetaching([$dba->id]);
            $createdCrossUnits[] = $unit;
        }

        // ── Lecturers ─────────────────────────────────────────────
        $lecturers = [
            ['staff_number' => 'UICT/ST/001', 'name' => 'Mr. Paul Ssemwogerere',    'email' => 'p.ssemwogerere@uict.ac.ug',  'dept' => $ict->id],
            ['staff_number' => 'UICT/ST/002', 'name' => 'Ms. Agnes Nakamya',         'email' => 'a.nakamya@uict.ac.ug',       'dept' => $ict->id],
            ['staff_number' => 'UICT/ST/003', 'name' => 'Mr. Richard Kato',          'email' => 'r.kato@uict.ac.ug',          'dept' => $ict->id],
            ['staff_number' => 'UICT/ST/004', 'name' => 'Ms. Dorothy Namukasa',      'email' => 'd.namukasa@uict.ac.ug',      'dept' => $mgt->id],
            ['staff_number' => 'UICT/ST/005', 'name' => 'Mr. Geoffrey Wasswa',       'email' => 'g.wasswa@uict.ac.ug',        'dept' => $mgt->id],
            ['staff_number' => 'UICT/ST/006', 'name' => 'Ms. Immaculate Nabukeera',  'email' => 'i.nabukeera@uict.ac.ug',    'dept' => $ict->id],
            ['staff_number' => 'UICT/ST/007', 'name' => 'Mr. Charles Mugisha',       'email' => 'c.mugisha@uict.ac.ug',       'dept' => $mgt->id],
        ];

        $createdLecturers = [];
        foreach ($lecturers as $l) {
            $lec = Lecturer::firstOrCreate(['staff_number' => $l['staff_number']], [
                'name' => $l['name'],
                'email' => $l['email'],
                'department_id' => $l['dept'],
                'is_active' => true,
            ]);
            $createdLecturers[] = $lec;
        }

        // ── Coordinator accounts ──────────────────────────────────
        $coordICT = User::firstOrCreate(
            ['email' => 'coord.ict@uict.ac.ug'],
            ['name' => 'Ms. Harriet Nakabugo', 'password' => Hash::make('Coord@1234'), 'is_active' => true]
        );
        $coordICT->syncRoles(['coordinator']);
        $coordICT->programmes()->syncWithoutDetaching([$itb->id]);

        $coordMGT = User::firstOrCreate(
            ['email' => 'coord.mgt@uict.ac.ug'],
            ['name' => 'Mr. Robert Ssali', 'password' => Hash::make('Coord@1234'), 'is_active' => true]
        );
        $coordMGT->syncRoles(['coordinator']);
        $coordMGT->programmes()->syncWithoutDetaching([$dba->id]);

        // ── Students — ITB (20 students) ─────────────────────────
        $itbStudents = [
            ['reg' => 'UICT/ITB/24/001', 'name' => 'Aisha Nakato Ssemwanga'],
            ['reg' => 'UICT/ITB/24/002', 'name' => 'Brian Kizito Mulondo'],
            ['reg' => 'UICT/ITB/24/003', 'name' => 'Christine Atim Okello'],
            ['reg' => 'UICT/ITB/24/004', 'name' => 'Daniel Ssebugwawo'],
            ['reg' => 'UICT/ITB/24/005', 'name' => 'Esther Namulondo Nalwoga'],
            ['reg' => 'UICT/ITB/24/006', 'name' => 'Frank Lubwama Ssekandi'],
            ['reg' => 'UICT/ITB/24/007', 'name' => 'Gloria Nabukenya Tendo'],
            ['reg' => 'UICT/ITB/24/008', 'name' => 'Hassan Kateregga Mutyaba'],
            ['reg' => 'UICT/ITB/24/009', 'name' => 'Irene Namazzi Kiggundu'],
            ['reg' => 'UICT/ITB/24/010', 'name' => 'Joseph Wasswa Nsubuga'],
            ['reg' => 'UICT/ITB/24/011', 'name' => 'Khadijah Nansubuga'],
            ['reg' => 'UICT/ITB/24/012', 'name' => 'Lawrence Ssemakula Bbosa'],
            ['reg' => 'UICT/ITB/24/013', 'name' => 'Margaret Naluyinda'],
            ['reg' => 'UICT/ITB/24/014', 'name' => 'Nathan Mugabi Ssempa'],
            ['reg' => 'UICT/ITB/24/015', 'name' => 'Olivia Nakawuki Tendo'],
            ['reg' => 'UICT/ITB/24/016', 'name' => 'Patrick Lukyamuzi Ddumba'],
            ['reg' => 'UICT/ITB/24/017', 'name' => 'Rachael Nakirya Musoke'],
            ['reg' => 'UICT/ITB/24/018', 'name' => 'Samuel Kirunda Wamala'],
            ['reg' => 'UICT/ITB/24/019', 'name' => 'Tabitha Namirembe Ssali'],
            ['reg' => 'UICT/ITB/24/020', 'name' => 'Umar Ssenyonga Matovu'],
        ];

        // ── Students — DBA (18 students) ─────────────────────────
        $dbaStudents = [
            ['reg' => 'UICT/DBA/24/001', 'name' => 'Vivian Akello Ogenga'],
            ['reg' => 'UICT/DBA/24/002', 'name' => 'Wilson Mwesigwa Tumuhairwe'],
            ['reg' => 'UICT/DBA/24/003', 'name' => 'Yvonne Kobusinge Byarugaba'],
            ['reg' => 'UICT/DBA/24/004', 'name' => 'Zubair Ssentongo Kayongo'],
            ['reg' => 'UICT/DBA/24/005', 'name' => 'Annet Nakabugo Ssengendo'],
            ['reg' => 'UICT/DBA/24/006', 'name' => 'Benjamin Mugume Twinomugisha'],
            ['reg' => 'UICT/DBA/24/007', 'name' => 'Cissy Nanteza Nalwanga'],
            ['reg' => 'UICT/DBA/24/008', 'name' => 'Denis Byaruhanga Tumwesigye'],
            ['reg' => 'UICT/DBA/24/009', 'name' => 'Edith Kemigisha Rwabuhoro'],
            ['reg' => 'UICT/DBA/24/010', 'name' => 'Frederick Bagyenda Ntale'],
            ['reg' => 'UICT/DBA/24/011', 'name' => 'Grace Tumusiime Kabagenyi'],
            ['reg' => 'UICT/DBA/24/012', 'name' => 'Herbert Byamukama Tusiime'],
            ['reg' => 'UICT/DBA/24/013', 'name' => 'Immaculate Atuhaire Tumwine'],
            ['reg' => 'UICT/DBA/24/014', 'name' => 'Joel Tumwesigye Bazira'],
            ['reg' => 'UICT/DBA/24/015', 'name' => 'Ketty Nakimuli Ssemanda'],
            ['reg' => 'UICT/DBA/24/016', 'name' => 'Leonard Ssembatya Waiswa'],
            ['reg' => 'UICT/DBA/24/017', 'name' => 'Mercy Nabirye Mulindwa'],
            ['reg' => 'UICT/DBA/24/018', 'name' => 'Nicholas Tumuhimbise Kateera'],
        ];

        $allITBStudents = [];
        $allDBAStudents = [];

        foreach ($itbStudents as $s) {
            $student = Student::firstOrCreate(
                ['registration_number' => $s['reg']],
                [
                    'programme_id' => $itb->id,
                    'name' => $s['name'],
                    'year_of_study' => 1,
                    'intake' => 'August 2024',
                    'status' => 'active',
                ]
            );
            $allITBStudents[] = $student;
        }

        foreach ($dbaStudents as $s) {
            $student = Student::firstOrCreate(
                ['registration_number' => $s['reg']],
                [
                    'programme_id' => $dba->id,
                    'name' => $s['name'],
                    'year_of_study' => 1,
                    'intake' => 'August 2024',
                    'status' => 'active',
                ]
            );
            $allDBAStudents[] = $student;
        }

        // ── Enrollments ───────────────────────────────────────────
        $allITBUnits = array_merge($createdITBUnits, $createdCrossUnits);
        $allDBAUnits = array_merge($createdDBAUnits, $createdCrossUnits);

        foreach ($allITBStudents as $student) {
            foreach ($allITBUnits as $unit) {
                Enrollment::firstOrCreate(
                    ['student_id' => $student->id, 'course_unit_id' => $unit->id, 'academic_year_id' => $ay->id, 'semester_id' => $sem2->id],
                    [
                        'enrollment_type' => in_array($unit, $createdCrossUnits) ? 'cross_cutting' : 'regular',
                        'added_by' => $admin->id,
                    ]
                );
            }
        }

        foreach ($allDBAStudents as $student) {
            foreach ($allDBAUnits as $unit) {
                Enrollment::firstOrCreate(
                    ['student_id' => $student->id, 'course_unit_id' => $unit->id, 'academic_year_id' => $ay->id, 'semester_id' => $sem2->id],
                    [
                        'enrollment_type' => in_array($unit, $createdCrossUnits) ? 'cross_cutting' : 'regular',
                        'added_by' => $admin->id,
                    ]
                );
            }
        }

        // ── Sessions & Attendance ─────────────────────────────────
        // Build sessions for ITB1201 and DBA1201 — 7 sessions each, all closed
        // Varied attendance to make reports interesting

        $sessionPlan = [
            // ITB1201 — Introduction to Programming
            [
                'unit' => $createdITBUnits[0],  // ITB1201
                'coordinator' => $coordICT,
                'lecturer' => $createdLecturers[0], // Mr. Paul Ssemwogerere
                'students' => $allITBStudents,
                'sessions' => [
                    ['date' => '2025-01-20', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block A, Room 101', 'topic' => 'Introduction to Algorithms',        'week' => 1, 'rate' => 0.95],
                    ['date' => '2025-01-27', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block A, Room 101', 'topic' => 'Variables and Data Types',           'week' => 2, 'rate' => 0.90],
                    ['date' => '2025-02-03', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block A, Room 101', 'topic' => 'Control Structures',                 'week' => 3, 'rate' => 0.75],
                    ['date' => '2025-02-10', 'slot' => 'morning',   'mode' => 'online',   'venue' => null,                'topic' => 'Functions and Scope',                'week' => 4, 'rate' => 0.60],
                    ['date' => '2025-02-17', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block A, Room 101', 'topic' => 'Arrays and Loops',                   'week' => 5, 'rate' => 0.80],
                    ['date' => '2025-02-24', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block A, Room 101', 'topic' => 'Object Oriented Concepts',           'week' => 6, 'rate' => 0.70],
                    ['date' => '2025-03-03', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block A, Room 101', 'topic' => 'File Handling',                      'week' => 7, 'rate' => 0.85],
                ],
            ],
            // ITB1202 — Computer Networks
            [
                'unit' => $createdITBUnits[1],  // ITB1202
                'coordinator' => $coordICT,
                'lecturer' => $createdLecturers[2], // Mr. Richard Kato
                'students' => $allITBStudents,
                'sessions' => [
                    ['date' => '2025-01-21', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block B, Lab 1',   'topic' => 'OSI Model',                          'week' => 1, 'rate' => 0.90],
                    ['date' => '2025-01-28', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block B, Lab 1',   'topic' => 'IP Addressing',                      'week' => 2, 'rate' => 0.85],
                    ['date' => '2025-02-04', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block B, Lab 1',   'topic' => 'Network Topologies',                 'week' => 3, 'rate' => 0.80],
                    ['date' => '2025-02-11', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block B, Lab 1',   'topic' => 'TCP/IP Protocols',                   'week' => 4, 'rate' => 0.65],
                    ['date' => '2025-02-18', 'slot' => 'afternoon', 'mode' => 'online',   'venue' => null,                'topic' => 'Network Security Basics',            'week' => 5, 'rate' => 0.55],
                    ['date' => '2025-02-25', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block B, Lab 1',   'topic' => 'Routing and Switching',              'week' => 6, 'rate' => 0.75],
                ],
            ],
            // DBA1201 — Principles of Management
            [
                'unit' => $createdDBAUnits[0],  // DBA1201
                'coordinator' => $coordMGT,
                'lecturer' => $createdLecturers[3], // Ms. Dorothy Namukasa
                'students' => $allDBAStudents,
                'sessions' => [
                    ['date' => '2025-01-20', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block C, Room 201', 'topic' => 'Introduction to Management',        'week' => 1, 'rate' => 0.95],
                    ['date' => '2025-01-27', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block C, Room 201', 'topic' => 'Planning and Decision Making',       'week' => 2, 'rate' => 0.88],
                    ['date' => '2025-02-03', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block C, Room 201', 'topic' => 'Organisational Structures',          'week' => 3, 'rate' => 0.83],
                    ['date' => '2025-02-10', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block C, Room 201', 'topic' => 'Leadership Styles',                  'week' => 4, 'rate' => 0.72],
                    ['date' => '2025-02-17', 'slot' => 'afternoon', 'mode' => 'online',   'venue' => null,                'topic' => 'Motivation Theories',                'week' => 5, 'rate' => 0.61],
                    ['date' => '2025-02-24', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block C, Room 201', 'topic' => 'Control and Evaluation',             'week' => 6, 'rate' => 0.78],
                    ['date' => '2025-03-03', 'slot' => 'afternoon', 'mode' => 'physical', 'venue' => 'Block C, Room 201', 'topic' => 'Strategic Management',               'week' => 7, 'rate' => 0.89],
                ],
            ],
            // DBA1202 — Business Communication (substitute lecturer demo)
            [
                'unit' => $createdDBAUnits[1],  // DBA1202
                'coordinator' => $coordMGT,
                'lecturer' => $createdLecturers[6], // Mr. Charles Mugisha (substitute)
                'students' => $allDBAStudents,
                'sessions' => [
                    ['date' => '2025-01-22', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block C, Room 202', 'topic' => 'Effective Communication',           'week' => 1, 'rate' => 0.94],
                    ['date' => '2025-01-29', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block C, Room 202', 'topic' => 'Report Writing',                    'week' => 2, 'rate' => 0.83],
                    ['date' => '2025-02-05', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block C, Room 202', 'topic' => 'Presentation Skills',               'week' => 3, 'rate' => 0.77],
                    ['date' => '2025-02-12', 'slot' => 'morning',   'mode' => 'online',   'venue' => null,                'topic' => 'Email and Professional Writing',    'week' => 4, 'rate' => 0.66],
                    ['date' => '2025-02-19', 'slot' => 'morning',   'mode' => 'physical', 'venue' => 'Block C, Room 202', 'topic' => 'Negotiation Skills',                'week' => 5, 'rate' => 0.72],
                ],
            ],
            // GEN1201 — Entrepreneurship (cross-cutting — both programmes)
            [
                'unit' => $createdCrossUnits[0], // GEN1201
                'coordinator' => $coordICT,             // ITB coordinator owns it
                'lecturer' => $createdLecturers[5],  // Ms. Immaculate Nabukeera
                'students' => array_merge($allITBStudents, $allDBAStudents), // Both programmes
                'sessions' => [
                    ['date' => '2025-01-23', 'slot' => 'evening',   'mode' => 'physical', 'venue' => 'Main Hall',          'topic' => 'Introduction to Entrepreneurship', 'week' => 1, 'rate' => 0.88],
                    ['date' => '2025-02-06', 'slot' => 'evening',   'mode' => 'physical', 'venue' => 'Main Hall',          'topic' => 'Business Idea Generation',          'week' => 3, 'rate' => 0.76],
                    ['date' => '2025-02-20', 'slot' => 'evening',   'mode' => 'physical', 'venue' => 'Main Hall',          'topic' => 'Business Plan Basics',              'week' => 5, 'rate' => 0.70],
                    ['date' => '2025-03-06', 'slot' => 'evening',   'mode' => 'physical', 'venue' => 'Main Hall',          'topic' => 'Pitching and Presentation',         'week' => 7, 'rate' => 0.82],
                ],
            ],
        ];

        // ── Build sessions and mark attendance ────────────────────
        foreach ($sessionPlan as $plan) {
            foreach ($plan['sessions'] as $sessionData) {
                $session = LectureSession::firstOrCreate(
                    [
                        'course_unit_id' => $plan['unit']->id,
                        'date' => $sessionData['date'],
                        'session_slot' => $sessionData['slot'],
                        'academic_year_id' => $ay->id,
                        'semester_id' => $sem2->id,
                    ],
                    [
                        'lecturer_id' => $plan['lecturer']->id,
                        'coordinator_id' => $plan['coordinator']->id,
                        'start_time' => match ($sessionData['slot']) {
                            'morning' => '08:00',
                            'afternoon' => '14:00',
                            'evening' => '17:30',
                        },
                        'end_time' => match ($sessionData['slot']) {
                            'morning' => '10:00',
                            'afternoon' => '16:00',
                            'evening' => '19:30',
                        },
                        'mode' => $sessionData['mode'],
                        'venue' => $sessionData['venue'],
                        'topic' => $sessionData['topic'],
                        'week_number' => $sessionData['week'],
                        'status' => 'closed',
                        'closed_by' => $plan['coordinator']->id,
                        'closed_at' => now()->subDays(rand(1, 30)),
                    ]
                );

                // Mark attendance with realistic variation
                foreach ($plan['students'] as $index => $student) {
                    // Distribute attendance based on rate
                    // First few students are high attendees, last few are low
                    $studentRate = $sessionData['rate'];

                    // Make attendance vary per student realistically:
                    // ~20% of students consistently miss more (below threshold)
                    $totalStudents = count($plan['students']);
                    $studentPosition = $index / $totalStudents;

                    $adjustedRate = match (true) {
                        $studentPosition > 0.80 => $studentRate * 0.45, // Bottom 20% — will fail threshold
                        $studentPosition > 0.65 => $studentRate * 0.70, // Next 15% — borderline
                        default => min($studentRate * 1.05, 1.0), // Top 65% — good attendance
                    };

                    // Deterministic per student+session so re-seeding is consistent
                    $seed = crc32($student->registration_number.$session->id);
                    $rand = abs($seed % 100) / 100;

                    $status = match (true) {
                        $rand < $adjustedRate * 0.85 => 'present',
                        $rand < $adjustedRate => 'late',
                        $rand < $adjustedRate + 0.05 => 'excused',
                        default => 'absent',
                    };

                    AttendanceRecord::firstOrCreate(
                        ['lecture_session_id' => $session->id, 'student_id' => $student->id],
                        ['status' => $status, 'marked_by' => $plan['coordinator']->id, 'marked_at' => now()]
                    );
                }
            }
        }

        // ── One open session for demo purposes ────────────────────
        // So the dashboard shows an open session that needs marking
        $openSession = LectureSession::firstOrCreate(
            [
                'course_unit_id' => $createdITBUnits[3]->id, // ITB1204
                'date' => now()->format('Y-m-d'),
                'session_slot' => 'morning',
                'academic_year_id' => $ay->id,
                'semester_id' => $sem2->id,
            ],
            [
                'lecturer_id' => $createdLecturers[1]->id, // Ms. Agnes Nakamya
                'coordinator_id' => $coordICT->id,
                'start_time' => '08:00',
                'end_time' => '10:00',
                'mode' => 'physical',
                'venue' => 'Block A, Room 103',
                'topic' => 'Requirements Engineering',
                'week_number' => 8,
                'status' => 'open',
            ]
        );

        // Pre-populate absent records so the marking screen has students ready
        foreach ($allITBStudents as $student) {
            AttendanceRecord::firstOrCreate(
                ['lecture_session_id' => $openSession->id, 'student_id' => $student->id],
                ['status' => 'absent', 'marked_by' => $coordICT->id, 'marked_at' => now()]
            );
        }

        // ── Output summary ────────────────────────────────────────
        $this->command->info('');
        $this->command->info('✓ UICT Demo Data Seeded Successfully');
        $this->command->info('');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Super Admin',        'admin@uict.ac.ug',      'Admin@1234'],
                ['Registrar',          'registrar@uict.ac.ug',  'Registrar@1234'],
                ['Coordinator (ICT)',  'coord.ict@uict.ac.ug',  'Coord@1234'],
                ['Coordinator (MGT)',  'coord.mgt@uict.ac.ug',  'Coord@1234'],
            ]
        );
        $this->command->info('');
        $this->command->info('Programmes:   ITB (20 students) · DBA (18 students)');
        $this->command->info('Units:        5 ITB + 5 DBA + 2 cross-cutting (GEN)');
        $this->command->info('Sessions:     '.LectureSession::where('status', 'closed')->count().' closed · 1 open');
        $this->command->info('Attendance:   Varied rates — ~20% of students below 75% threshold');
        $this->command->warn('Change all passwords before going live.');
        $this->command->info('');
    }
}
