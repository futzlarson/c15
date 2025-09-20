<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f8fafc;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            text-align: center;
            color: #374151;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #374151;
            font-weight: 500;
        }
        
        input[type="url"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.2s;
        }
        
        input[type="url"]:focus {
            outline: none;
            border-color: #3b82f6;
        }
        
        .submit-btn {
            background-color: #3b82f6;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.2s;
            width: 100%;
        }
        
        .submit-btn:hover {
            background-color: #2563eb;
        }
        
        .flash-message {
            background-color: #dcfce7;
            border: 1px solid #16a34a;
            color: #15803d;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .flash-message h3 {
            margin: 0 0 8px 0;
            font-size: 16px;
        }
        
        .short-url {
            background-color: #f8fafc;
            padding: 8px 12px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 14px;
            word-break: break-all;
            margin: 8px 0;
        }
        
        .copy-btn {
            background-color: #6b7280;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            margin-top: 8px;
        }
        
        .copy-btn:hover {
            background-color: #4b5563;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>URL Shortener</h1>

        @if(isset($url))
        <div class="flash-message">
            <h3>✅ URL shortened successfully!</h3>
            <div>
                <strong>Original:</strong> {{ $url->original }}
            </div>
            <div>
                <strong>Short URL:</strong>
                <div class="short-url" id="shortUrl">{{ url('/') }}/{{ $url->code }}</div>
                <button class="copy-btn" onclick="copyToClipboard()">Copy to Clipboard</button>
            </div>
        </div>
        @endif
        
        <form action="#" method="POST">
            @csrf
            <div class="form-group">
                <label for="original_url">Enter URL to shorten:</label>
                <input 
                    type="url" 
                    id="original_url" 
                    name="original_url" 
                    placeholder="https://example.com/very-long-url" 
                    required
                >
            </div>
            
            <button type="submit" class="submit-btn">
                Shorten URL
            </button>
        </form>
    </div>
    
    <script>
        function copyToClipboard() {
            const shortUrl = document.getElementById('shortUrl').textContent;
            navigator.clipboard.writeText(shortUrl).then(function() {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = 'Copied!';
                btn.style.backgroundColor = '#16a34a';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.backgroundColor = '#6b7280';
                }, 2000);
            });
        }
    </script>
</body>
</html>