import os, re
views_dir = "d:/laragon/www/prima-kid/resources/views"
replacements = [
    (re.compile(r'\b(from|to|via)-teal-[56789]00'), r'\1-teal-400'),
    (re.compile(r'\b(from|to|via)-blue-[56789]00'), r'\1-blue-300'),
    (re.compile(r'\b(from|to|via)-emerald-[56789]00'), r'\1-emerald-300'),
    (re.compile(r'\b(from|to|via)-amber-[56789]00'), r'\1-amber-300'),
]

for root, dirs, files in os.walk(views_dir):
    for file in files:
        if file.endswith('.blade.php'):
            path = os.path.join(root, file)
            with open(path, 'r', encoding='utf-8') as f:
                content = f.read()
            original = content
            # apply replacements
            for regex, repl in replacements:
                content = regex.sub(repl, content)
            
            # also replace dynamic blade variable trailing colors e.g. from-{{ $x }}-600 to -400 (for teal/pink) or -300
            # Since teal is 400 and others are 300, we can just unify to 300 or 400. Let's make dynamic ones -300 for blue/amber/emerald, but we don't know which is which. Let's just use 300.
            content = re.sub(r'(\b(from|to|via)-\{\{[^}]+\}\})-[56789]00', r'\1-300', content)

            if content != original:
                with open(path, 'w', encoding='utf-8') as f:
                    f.write(content)
                print(f'Updated {file}')
