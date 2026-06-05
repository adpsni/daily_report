Set WshShell = CreateObject("WScript.Shell") 
WshShell.Run chr(34) & "C:\xampp\htdocs\daily_report\webhook\ngrok" & Chr(34), 0
Set WshShell = Nothing
