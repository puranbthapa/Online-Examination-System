# Bulk Question Management Guide

## Overview
The Bulk Question Management system allows you to import and export large numbers of questions using Excel/CSV files, making it easy to manage your question bank efficiently.

## Features
- **Import Questions**: Upload CSV files with multiple questions
- **Export Questions**: Download existing questions as CSV files
- **Template Download**: Get a properly formatted template file
- **Filter Export**: Export questions by subject, class, or specific exam
- **Validation**: Automatic data validation during import
- **Error Reporting**: Detailed feedback on import issues

## File Format Requirements

### CSV Column Structure (Required Order)
1. **Question** - The question text
2. **Option A** - First answer choice
3. **Option B** - Second answer choice  
4. **Option C** - Third answer choice
5. **Option D** - Fourth answer choice
6. **Correct Answer** - Must be A, B, C, or D
7. **Subject** - Subject name (e.g., Mathematics, Science)
8. **Class** - Class level (e.g., 8, 9, 10)
9. **Difficulty** - easy, medium, or hard
10. **Marks** - Points for question (1-10)

### Sample CSV Content
```csv
Question,Option A,Option B,Option C,Option D,Correct Answer,Subject,Class,Difficulty,Marks
"What is the capital of India?",Mumbai,"New Delhi",Kolkata,Chennai,B,Geography,8,easy,1
"Which planet is known as the Red Planet?",Venus,Mars,Jupiter,Saturn,B,Science,8,medium,2
"What is 2 + 2?",3,4,5,6,B,Mathematics,6,easy,1
```

## How to Import Questions

### Step 1: Prepare Your CSV File
1. Open Excel or Google Sheets
2. Create columns with the exact headers shown above
3. Fill in your questions row by row
4. Save as CSV format (.csv)

### Step 2: Upload the File
1. Go to "Bulk Questions" from Exam Management
2. Click the upload area or drag and drop your CSV file
3. Click "Import Questions" button
4. Review the import results

### Step 3: Verify Import
- Check success/error messages
- Review imported questions in the question management section
- Fix any errors and re-import if needed

## How to Export Questions

### Export All Questions
1. Go to "Bulk Questions" page
2. Leave filters empty
3. Click "Export to CSV"
4. Download will start automatically

### Export by Subject/Class
1. Select desired Subject and/or Class filters
2. Click "Export to CSV"
3. Only matching questions will be exported

### Export Exam-Specific Questions
1. Access "Bulk Questions" from within an exam's question management
2. Click "Export to CSV"
3. Only questions linked to that exam will be exported

## Common Issues and Solutions

### Import Errors
- **"Insufficient columns"** - Make sure you have all 10 required columns
- **"Invalid correct answer"** - Use only A, B, C, or D (uppercase)
- **"Missing question or options"** - All question and option fields must be filled
- **"Database error"** - Check for duplicate questions or invalid characters

### File Format Issues
- **Excel files not supported** - Convert to CSV format first
- **Encoding problems** - Save CSV with UTF-8 encoding
- **Special characters** - Ensure proper escaping of quotes and commas

### Best Practices
1. **Start Small** - Test with 5-10 questions first
2. **Use Template** - Download the provided template as a starting point
3. **Validate Data** - Check your CSV in a text editor before uploading
4. **Backup First** - Export existing questions before large imports
5. **Review Imports** - Always check imported questions for accuracy

## Template Download
- Click "Download Template" to get a properly formatted CSV file
- Includes sample questions to guide your formatting
- Use this as a starting point for your question files

## Advanced Tips

### Bulk Updates
- Export questions, modify in Excel, then re-import
- System will skip duplicate questions during import

### Question Organization
- Use consistent subject and class naming
- Group similar difficulty questions together
- Consider using descriptive question text for easy identification

### Large Files
- For files with 100+ questions, import in batches
- Monitor server timeout limits for very large uploads
- Consider splitting large files into smaller chunks

## Integration with Exam System
- Imported questions appear in the general question pool
- Link questions to specific exams using the question management interface
- Questions can be reused across multiple exams
- Maintain question bank independently of individual exams

## File Management
- Uploaded files are automatically cleaned up after import
- Export files are generated on-demand
- No permanent file storage on server (security benefit)

## Support
For issues with bulk question management:
1. Check the format guide on the bulk questions page
2. Verify your CSV file structure
3. Start with the provided template
4. Test with small batches first
5. Review error messages carefully for specific guidance