<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JSON Request</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .form-container {
            width: 40%;
            padding-right: 20px;
            border-right: 2px solid #ddd;
        }

        .result-container {
            width: 60%;
            padding-left: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
            font-size: 16px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #0056b3;
        }

        pre {
            background: #222;
            color: #0f0;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            white-space: pre-wrap;
            word-wrap: break-word;
            max-height: 350px;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
            }
            .form-container, .result-container {
                width: 100%;
                padding: 0;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="form-container">
            <h2>JSON Request</h2>
            <form id="requestForm">
                <label for="tgl_awal">Tanggal Awal:</label>
                <input type="date" id="tgl_awal" name="tgl_awal" required value="2024-06-01">
                
                <label for="tgl_akhir">Tanggal Akhir:</label>
                <input type="date" id="tgl_akhir" name="tgl_akhir" required value="2024-06-01">
                
                <label for="plant">Plant:</label>
                <input type="text" id="plant" name="plant" value="SRSE">
                
                <label for="material">Material:</label>
                <input type="text" id="material" name="material">
                
                <label for="no_io">No IO:</label>
                <input type="text" id="no_io" name="no_io">
                
                <button type="submit">Submit</button>
            </form>
        </div>

        <div class="result-container">
            <h2>Hasil JSON</h2>
            <pre id="response">📥 Hasil JSON akan tampil di sini...</pre>
        </div>
    </div>

    <script>
        document.getElementById('requestForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const data = {
                tgl_awal: document.getElementById('tgl_awal').value,
                tgl_akhir: document.getElementById('tgl_akhir').value,
                plant: document.getElementById('plant').value,
                material: document.getElementById('material').value || "",
                no_io: document.getElementById('no_io').value || ""
            };

            if (!data.tgl_awal || !data.tgl_akhir || !data.plant) {
                document.getElementById('response').textContent = "❌ Parameter tidak lengkap!";
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'get/get-sap.php', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.timeout = 5000;

            xhr.onload = function() {
                if (xhr.status === 200) {
                    const xmlResponse = xhr.responseText;
                    try {
                        const jsonData = xmlToJson(xmlResponse);
                        document.getElementById('response').textContent = JSON.stringify(jsonData, null, 2);
                        // console.log( JSON.stringify(jsonData, null, 2) );
                    } catch (error) {
                        document.getElementById('response').textContent = "❌ Gagal parse XML ke JSON.";
                    }
                } else {
                    document.getElementById('response').textContent = `❌ Error: ${xhr.status} ${xhr.statusText}`;
                }
            };

            xhr.onerror = function() {
                document.getElementById('response').textContent = "❌ Terjadi kesalahan koneksi.";
            };

            xhr.ontimeout = function() {
                document.getElementById('response').textContent = "⏳ Koneksi terputus, coba lagi.";
            };

            xhr.send(JSON.stringify(data));
            document.getElementById('response').textContent = "⏳ Mengirim permintaan...";
        });

        function xmlToJson(xmlStr) {
            const parser = new DOMParser();
            const xml = parser.parseFromString(xmlStr, "text/xml");

            function parseNode(node) {
                if (node.nodeType === 3) {
                    return node.nodeValue.trim();
                }

                const obj = {};
                if (node.attributes) {
                    for (let attr of node.attributes) {
                        obj[attr.nodeName] = attr.nodeValue;
                    }
                }

                for (let child of node.childNodes) {
                    const childName = child.nodeName;
                    const childData = parseNode(child);

                    if (childName === "#text") {
                        if (Object.keys(obj).length === 0) {
                            return childData;
                        }
                    } else {
                        if (!obj[childName]) {
                            obj[childName] = childData;
                        } else {
                            if (!Array.isArray(obj[childName])) {
                                obj[childName] = [obj[childName]];
                            }
                            obj[childName].push(childData);
                        }
                    }
                }

                return obj;
            }

            return parseNode(xml.documentElement);
        }
    </script>
</body>
</html>
