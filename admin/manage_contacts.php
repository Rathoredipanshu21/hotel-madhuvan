<?php
// Include Database
require_once '../config/db.php';

// Handle Mark as Read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $id = mysqli_real_escape_string($conn, $_GET['mark_read']);
    mysqli_query($conn, "UPDATE hotel_contacts SET status = 'Read' WHERE id = '$id'");
    header("Location: manage_contacts.php");
    exit();
}

// Fetch Contacts
$fetchQuery = "SELECT * FROM hotel_contacts ORDER BY id DESC";
$result = mysqli_query($conn, $fetchQuery);
$messages = [];
$unread_count = 0;

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $messages[] = $row;
        if($row['status'] === 'Unread') { $unread_count++; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries | Admin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #F8FAFC; overflow-x: clip !important; }
        .bg-pattern { background-image: radial-gradient(rgba(236, 50, 55, 0.05) 2px, transparent 2px); background-size: 30px 30px; }
    </style>
</head>
<body class="antialiased text-slate-800 pb-20 bg-pattern">

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 mt-10">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-6 md:p-8 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-down">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-[#EC3237] text-xl shrink-0">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <div>
                    <h1 class="font-serif text-2xl md:text-3xl font-extrabold text-slate-900">Customer Inquiries</h1>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Review and manage contact form submissions.</p>
                </div>
            </div>
            <div class="mt-4 sm:mt-0 flex gap-3">
                <div class="bg-rose-50 border border-rose-200 px-5 py-2.5 rounded-xl font-bold text-rose-600 text-sm flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-bell"></i> Unread: <?php echo $unread_count; ?>
                </div>
                <div class="bg-slate-50 border border-slate-200 px-5 py-2.5 rounded-xl font-bold text-slate-600 text-sm flex items-center gap-2 shadow-sm">
                    Total: <?php echo count($messages); ?>
                </div>
            </div>
        </div>

        <div class="mt-8 bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-900 text-white text-[11px] md:text-xs uppercase tracking-wider">
                            <th class="px-6 py-5 font-bold rounded-tl-3xl">Date</th>
                            <th class="px-6 py-5 font-bold">Client Name</th>
                            <th class="px-6 py-5 font-bold">Subject</th>
                            <th class="px-6 py-5 font-bold">Status</th>
                            <th class="px-6 py-5 font-bold text-center rounded-tr-3xl">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php foreach($messages as $msg): 
                            $isUnread = ($msg['status'] === 'Unread');
                            $badgeClass = $isUnread ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-500 border-slate-200';
                            $rowClass = $isUnread ? 'bg-red-50/30' : 'hover:bg-slate-50';
                        ?>
                        <tr class="<?php echo $rowClass; ?> transition-colors group">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-600"><?php echo date('d M Y', strtotime($msg['created_at'])); ?></span>
                                <span class="block text-xs text-slate-400 mt-0.5"><?php echo date('h:i A', strtotime($msg['created_at'])); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 <?php echo $isUnread ? 'text-[#EC3237]' : ''; ?>"><?php echo htmlspecialchars($msg['name']); ?></div>
                                <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2">
                                    <i class="fa-solid fa-phone text-slate-300"></i> <?php echo htmlspecialchars($msg['phone']); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">
                                <?php echo htmlspecialchars($msg['subject']); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold border <?php echo $badgeClass; ?>">
                                    <?php echo $isUnread ? '<i class="fa-solid fa-circle-exclamation"></i> New' : '<i class="fa-solid fa-check-double"></i> Read'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <button onclick='openMessageModal(<?php echo json_encode($msg); ?>)' class="bg-white border border-slate-200 text-slate-600 hover:text-white hover:bg-slate-800 hover:border-slate-800 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm transform group-hover:-translate-y-0.5">
                                    <i class="fa-regular fa-envelope-open"></i> Read
                                </button>
                                <?php if($isUnread): ?>
                                    <a href="?mark_read=<?php echo $msg['id']; ?>" class="bg-[#EC3237] text-white px-3 py-2 rounded-xl text-xs font-bold shadow-md hover:bg-[#D32B31] transition-all">
                                        <i class="fa-solid fa-check"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if(empty($messages)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-slate-400">
                                <i class="fa-regular fa-folder-open text-4xl mb-3 text-slate-300 block"></i>
                                <p class="font-medium text-sm">No messages received yet.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="messageModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-2xl rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]">
            
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-[#EC3237]"><i class="fa-solid fa-comment-dots"></i></div>
                    <h2 class="font-serif text-xl font-bold text-slate-900">Message Details</h2>
                </div>
                <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-rose-100 hover:text-rose-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 md:p-8 overflow-y-auto">
                <div class="grid grid-cols-2 gap-4 mb-6 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">From</p>
                        <p class="font-bold text-slate-800 text-sm" id="m_name">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Received On</p>
                        <p class="font-bold text-slate-800 text-sm" id="m_date">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Phone</p>
                        <p class="font-semibold text-slate-600 text-sm" id="m_phone">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Email</p>
                        <a href="#" id="m_email" class="font-semibold text-hotel-red text-sm hover:underline">-</a>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 border-b border-slate-100 pb-2">Subject: <span class="text-slate-800 font-extrabold" id="m_subject"></span></h4>
                    <div class="bg-white border border-slate-200 p-5 rounded-xl shadow-inner mt-4">
                        <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-wrap font-medium" id="m_message">-</p>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end">
                <button onclick="closeModal()" class="bg-slate-900 hover:bg-[#EC3237] text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-md">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50 });

        const modal = document.getElementById('messageModal');
        const modalBox = modal.querySelector('div');

        function openMessageModal(data) {
            document.getElementById('m_name').innerText = data.name;
            document.getElementById('m_phone').innerText = data.phone;
            document.getElementById('m_email').innerText = data.email;
            document.getElementById('m_email').href = "mailto:" + data.email;
            document.getElementById('m_subject').innerText = data.subject;
            document.getElementById('m_message').innerText = data.message;
            document.getElementById('m_date').innerText = new Date(data.created_at).toLocaleString('en-GB');

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalBox.classList.remove('scale-95');
            }, 10);
        }

        function closeModal() {
            modal.classList.add('opacity-0');
            modalBox.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }
    </script>
</body>
</html>