function showContent(tag) {
    var content = document.getElementById('content');
    content.innerHTML = '';

    if (tag === 'gioi-thieu') {
        content.innerHTML =
            '<h3>Giới thiệu về DESI</h3>' +
            '<p>DESI Cinemas là hệ thống rạp chiếu phim thuộc công ty cổ phần DESI- công ty Việt Nam, ' +
            'đã thành lập được 2 năm và sở hữu đội ngũ vận hành vô cùng chuyên nghiệp, ' +
            'nhận được nhiều lời khen từ các khách hàng và nhà đầu tư. DESI Cinemas hiện đang vận hành ' +
            'hai cụm rạp bao gồm: DESI Quy Nhơn và DESI An Nhơn</p>' +
            '<p>Tính tới thời điểm hiện tại, DESI Cinemas có tổng cộng 10 phòng chiếu phim và 1.000 ghế ngồi, ' +
            'tất cả đều được trang bị hệ thống máy chiếu Christie tối tân và hệ thống âm thanh hiện đại, ' +
            'mang đến cho khán giả những trải nghiệm điện ảnh đỉnh cao.</p>';
    } else if (tag === 'lien-he') {
        content.innerHTML = `
        <div id="map"></div>
        <div class="contact-container">
            <div class="customer-care">
                <h3>Chăm sóc khách hàng</h3>
                <p>Hotline: 1900 1234</p>
                <p>Giờ làm việc: 8:00 - 22:00</p>
                <p>Email: info@desi.vn</p>
                <h3>Liên hệ hợp tác</h3>
                <p>Email hỗ trợ: baotranxsb@gmail.com </p>
            </div>
            <div class="contact-form">
                <h3>Liên hệ</h3>
                <form action="../Home/phan_hoi_nguoi_dung.php" method="POST">
                    <input type="text" name="hoten" placeholder="Tên của bạn" required>
                    <input type="email" name="email" placeholder="Email của bạn" required>
                    <input type="tel" name="phone" placeholder="Số điện thoại" required>
                    <textarea name="mota" placeholder="Nội dung liên hệ" required></textarea>
                    <button type="submit">Gửi</button>
                </form>
            </div>
        </div>`;
        initMap();
    } else if (tag === 'dieu-khoan') {
        content.innerHTML =
            '<h3>Điều khoản chung</h3>' +
            '<p>Chào mừng bạn đến với trang web đặt vé xem phim của DESI. Khi sử dụng trang web này, ' +
            'bạn đồng ý tuân thủ các điều khoản và điều kiện sử dụng dưới đây. ' +
            'Vui lòng đọc kỹ các điều khoản này trước khi sử dụng dịch vụ của chúng tôi.</p>' +

            '<h4>1. Trách nhiệm của người sử dụng</h4>' +
            '<p>Khi truy cập vào trang website này, bạn đồng ý chấp nhận mọi rủi ro. DESI và các đối tác không chịu trách nhiệm về bất kỳ tổn thất nào do những hậu quả trực tiếp, ' +
            'tình cờ hay gián tiếp; những thất thoát,chi phí (bao gồm chi phí pháp lý, chi phí tư vấn hoặc các khoản chi tiêu khác) có thể phát sinh trực tiếp hoặc gián tiếp do việc truy cập trang web hoặc khi tải dữ liệu về máy; ' +
            'những tổn hại gặp phải do virus, hành động phá hoại trực tiếp hay gián tiếp của hệ thống máy tính khác, ' +
            'đường dây điện thoại, phần cứng, phần mềm, lỗi chương trình, hoặc bất kì các lỗi nào khác; đường truyền dẫn của máy tính hoặc nối kết mạng bị chậm.</p>' +

            '<h4>2. Về nội dung trên trang website</h4>' +
            '<p> Tất cả thông tin trên trang web này được cung cấp cho bạn một cách trung thực như bản thân sự việc. DESI và các bên liên quan không bảo đảm, hay có bất kỳ tuyên bố nào liên quan đến tính chính xác, ' +
            'tin cậy của việc sử dụng hay kết quả của việc sử dụng nội dung trên trang web này. Nội dung trên trang web được cung cấp vì lợi ích của cộng đồng và có tính phí thương mại. ' +
            'Các cá nhân và tổ chức không được phép sử dụng nội dung trên trang web này với mục đích thương mại mà không có sự đồng ý bằng văn bản của DESI. ' +
            'Mặc dù DESI cố gắng cập nhật thường xuyên các nội dung, chúng tôi không bảo đảm rằng các thông tin đó là mới nhất, chính xác hay đầy đủ. Tất cả các nội dung trên trang web có thể được thay đổi bất kỳ lúc nào.</p>' +

            '<h4>3. Về bản quyền</h4>' +
            '<p> DESI là chủ bản quyền của trang web này. Việc chỉnh sửa trang, nội dung và sắp xếp thuộc về thẩm quyền của DESI. Sự chỉnh sửa, thay đổi, phân phối hoặc tái sử dụng những nội dung trong trang này vì bất kỳ mục đích nào khác được xem như vi phạm quyền lợi hợp pháp của DESI.</p>' +

            '<h4>4. Về việc sử dụng thông tin</h4>' +
            '<p>Chúng tôi sẽ không sử dụng thông tin cá nhân của bạn trên trang web này nếu không được phép. Nếu bạn đồng ý cung cấp thông tin cá nhân, bạn sẽ được bảo vệ. Thông tin của bạn sẽ được sử dụng để liên lạc với bạn nhằm thông báo các thông tin cập nhật của DESI như lịch chiếu phim, khuyến mại qua email hoặc bưu điện. ' +
            'Thông tin cá nhân của bạn sẽ không được gửi cho bất kỳ ai ngoài trang web của DESI, ngoại trừ những trường hợp cần thiết để bạn có thể tham gia vào trang web (những nhà cung cấp dịch vụ, đối tác, các công ty quảng cáo) và yêu cầu cung cấp bởi luật pháp. ' +
            'Nếu chúng tôi chia sẻ thông tin cá nhân của bạn cho các nhà cung cấp dịch vụ, công ty quảng cáo, các công ty đối tác liên quan, thì chúng tôi cũng yêu cầu họ bảo vệ thông tin cá nhân của bạn như cách chúng tôi thực hiện.</p>' +

            '<h4>5. Về việc tải dữ liệu</h4> <p>Nếu bạn tải về máy những phần mềm từ trang này, phần mềm và các dữ liệu tải sẽ thuộc bản quyền của DESI và cho phép bạn sử dụng. Bạn không được sở hữu những phần mềm đã tải mà DESI không nhượng quyền cho bạn. Bạn cũng không được phép bán, phân phối lại, hay bẻ khóa phần mềm.</p>' +

            '<h4>6. Thay đổi nội dung</h4> <p>DESI giữ quyền thay đổi, chỉnh sửa và loại bỏ những thông tin hợp pháp vào bất kỳ thời điểm nào vì bất kỳ lý do nào.</p>' +

            '<h4>7. Liên kết với các trang khác</h4>' +
            '<p>Mặc dù trang web này có thể được liên kết với những trang khác, DESI không trực tiếp hoặc gián tiếp tán thành, tổ chức, tài trợ, đứng sau hoặc sát nhập với những trang đó, trừ phi điều này được nêu ra rõ ràng. Khi truy cập vào trang web, ' +
            'bạn phải hiểu và chấp nhận rằng DESI không thể kiểm soát tất cả những trang liên kết với trang DESI và cũng không chịu trách nhiệm cho nội dung của những trang liên kết.</p>' +

            '<h4>8. Đưa thông tin lên trang website</h4>' +
            '<p>Bạn không được đưa lên hoặc chuyển tải lên trang web những hình ảnh, từ ngữ khiêu dâm, thô tục, xúc phạm, phỉ báng, bôi nhọ, đe dọa, những thông tin không hợp pháp hoặc những thông tin có thể dẫn đến việc vi phạm pháp luật, trách nhiệm pháp lý. ' +
            'DESI và tất cả các bên có liên quan đến việc xây dựng và quản lý trang web không chịu trách nhiệm hoặc có nghĩa vụ pháp lý đối với những phát sinh từ nội dung do bạn tải lên trang web.</p>' +

            '<h4>9. Luật áp dụng</h4>' +
            '<p>Mọi hoạt động phát sinh từ trang web này sẽ được phân tích và đánh giá theo luật pháp Việt Nam. Việc bạn sử dụng trang web này đồng nghĩa với việc bạn đồng ý với những thỏa thuận này. Nếu bạn không đồng ý, xin vui lòng không sử dụng trang web.</p>' +

            '<h4>10. Tài khoản người dùng</h4>' +
            '<p>Để sử dụng một số dịch vụ nhất định, bạn có thể cần phải tạo một tài khoản người dùng. Bạn có trách nhiệm bảo mật thông tin đăng nhập của mình. Bạn đồng ý cung cấp thông tin chính xác, đầy đủ và cập nhật khi tạo tài khoản và sử dụng dịch vụ.</p>' +

            '<h4>11. Đặt vé</h4>' +
            '<p>Khi đặt vé qua trang web, bạn cần cung cấp thông tin chính xác về buổi chiếu, số lượng vé và các thông tin cần thiết khác. Sau khi đặt vé, bạn sẽ nhận được một email xác nhận. Vui lòng kiểm tra lại thông tin trong email này và liên hệ với chúng tôi ngay nếu có bất kỳ sai sót nào. ' +
            'Vé đã mua không thể đổi trả, trừ khi có quy định khác trong chính sách đổi trả của chúng tôi.</p>' +

            '<h4>12. Thanh toán</h4>' +
            '<p>Bạn đồng ý thanh toán đầy đủ các khoản phí phát sinh khi đặt vé, bao gồm giá vé, phí dịch vụ và các khoản phí khác nếu có. Chúng tôi sử dụng các phương thức thanh toán an toàn và bảo mật. Tuy nhiên, bạn cần kiểm tra kỹ thông tin thanh toán trước khi xác nhận giao dịch.</p>' +

            '<h4>13. Quy định tại rạp chiếu phim</h4>' +
            '<p>Khi sử dụng vé để xem phim, bạn cần tuân thủ các quy định và hướng dẫn của rạp chiếu phim. Bạn cần đến đúng giờ, giữ gìn trật tự và tuân thủ các quy định về an ninh và an toàn tại rạp.</p>' +

            '<h4>14. Bảo mật thông tin</h4>' +
            '<p>Chúng tôi cam kết bảo vệ thông tin cá nhân của bạn. Thông tin cá nhân của bạn sẽ được xử lý theo chính sách bảo mật của chúng tôi. Bạn có trách nhiệm bảo mật thông tin tài khoản và không chia sẻ nó với người khác.</p>' +

            '<h4>15. Trách nhiệm và giới hạn trách nhiệm</h4>' +
            '<p>Chúng tôi cố gắng đảm bảo rằng các thông tin trên trang web là chính xác và cập nhật, nhưng không chịu trách nhiệm về bất kỳ sai sót hoặc thiếu sót nào. Chúng tôi không chịu trách nhiệm cho bất kỳ thiệt hại trực tiếp, gián tiếp, ' +
            'ngẫu nhiên hoặc hậu quả nào phát sinh từ việc sử dụng trang web này hoặc dịch vụ của chúng tôi.</p>' +

            '<h4>16. Liên hệ</h4>' +
            '<p>Nếu bạn có bất kỳ câu hỏi hoặc yêu cầu nào liên quan đến các điều khoản và điều kiện này, vui lòng liên hệ với chúng tôi qua thông tin liên hệ được cung cấp trên trang web.</p>';
    } else if (tag === 'thanh-toan') {
        content.innerHTML =
            '<h3>Chính sách thanh toán</h3>' +

            '<h4>1. Phương thức thanh toán</h4>' +
            '<p><strong>Thanh toán trực tuyến:</strong> Khách hàng có thể thanh toán trực tuyến bằng thẻ tín dụng, thẻ ghi nợ (Visa, MasterCard, JCB), ví điện tử (Momo, ZaloPay, VNPay) ' +
            'hoặc các cổng thanh toán trực tuyến khác được chấp nhận trên trang web của chúng tôi.</p>' +
            '<p><strong>Thanh toán tại rạp:</strong> Khách hàng có thể chọn thanh toán tại rạp khi đến nhận vé. ' +
            'Tuy nhiên, việc này có thể không được áp dụng cho tất cả các buổi chiếu hoặc thời gian cao điểm. Vui lòng kiểm tra kỹ trước khi đặt vé.</p>' +

            '<h4>2. Quy trình thanh toán</h4>' +
            '<p><strong>Bước 1:</strong> Chọn phim, suất chiếu, và số lượng vé cần mua.</p>' +
            '<p><strong>Bước 2:</strong> Nhập các thông tin cần thiết như thông tin cá nhân, địa chỉ email và số điện thoại liên lạc.</p>' +
            '<p><strong>Bước 3:</strong> Chọn phương thức thanh toán mong muốn.</p>' +
            '<p><strong>Bước 4:</strong> Nhập thông tin thanh toán (đối với thanh toán trực tuyến) và xác nhận giao dịch.</p>' +
            '<p><strong>Bước 5:</strong> Sau khi thanh toán thành công, hệ thống sẽ gửi email xác nhận đặt vé và thông tin chi tiết về buổi chiếu cho khách hàng.</p>' +

            '<h4>3. Bảo mật thanh toán</h4>' +
            '<p>Chúng tôi cam kết bảo mật mọi thông tin thanh toán của khách hàng bằng cách sử dụng các công nghệ bảo mật hiện đại. ' +
            'Thông tin thẻ tín dụng hoặc thẻ ghi nợ sẽ được mã hóa và bảo vệ trong suốt quá trình giao dịch.</p>' +
            '<p>Chúng tôi không lưu trữ thông tin thẻ tín dụng của khách hàng trên hệ thống sau khi giao dịch hoàn tất.</p>' +

            '<h4>4. Chính sách hoàn tiền và hủy vé</h4>' +
            '<p><strong>Không hoàn tiền:</strong> Vé đã mua sẽ không được hoàn tiền, trừ khi có quy định khác trong chính sách hoàn vé của chúng tôi hoặc theo quy định của pháp luật.</p>' +
            '<p><strong>Hủy vé:</strong> Khách hàng có thể hủy vé trước thời gian chiếu phim theo quy định của rạp. Vui lòng liên hệ với bộ phận chăm sóc khách hàng để biết thêm chi tiết về quy trình hủy vé.</p>' +
            '<p><strong>Phí hủy vé:</strong> Một số trường hợp hủy vé có thể phát sinh phí hủy. Phí này sẽ được thông báo rõ ràng cho khách hàng trước khi hủy vé.</p>' +

            '<h4>5. Xử lý tranh chấp thanh toán</h4>' +
            '<p>Trong trường hợp xảy ra tranh chấp về thanh toán, chúng tôi sẽ xem xét và giải quyết trong vòng 30 ngày làm việc kể từ khi nhận được khiếu nại của khách hàng.</p>' +
            '<p>Khách hàng có thể liên hệ với bộ phận chăm sóc khách hàng của chúng tôi qua thông tin liên hệ được cung cấp trên trang web để được hỗ trợ giải quyết tranh chấp.</p>' +

            '<h4>6. Thuế và các khoản phí khác</h4>' +
            '<p>Giá vé được hiển thị trên trang web đã bao gồm thuế giá trị gia tăng (VAT) và các khoản phí dịch vụ khác (nếu có).</p>' +
            '<p>Bất kỳ khoản phí phát sinh nào khác sẽ được thông báo rõ ràng cho khách hàng trước khi thanh toán.</p>' +

            '<h4>7. Thay đổi phương thức thanh toán</h4>' +
            '<p>Khách hàng có thể thay đổi phương thức thanh toán sau khi đặt vé nhưng trước khi thanh toán, bằng cách hủy đơn hàng hiện tại và đặt lại vé với phương thức thanh toán mới.</p>' +
            '<p>Sau khi thanh toán thành công, việc thay đổi phương thức thanh toán không được chấp nhận.</p>' +

            '<h4>8. Liên hệ</h4>' +
            '<p>Nếu bạn có bất kỳ câu hỏi hoặc yêu cầu nào liên quan đến chính sách thanh toán này, ' +
            'vui lòng liên hệ với bộ phận chăm sóc khách hàng của chúng tôi qua thông tin liên hệ được cung cấp trên trang web.</p>';
    } else if (tag === 'bao-mat') {
        content.innerHTML =
            '<h3>Chính sách bảo mật</h3>' +

            '<h4>1. Mục đích và phạm vi thu thập thông tin</h4>' +
            '<p><strong>Mục đích thu thập thông tin:</strong> Chúng tôi thu thập thông tin cá nhân của bạn nhằm cung cấp dịch vụ đặt vé xem phim, cải thiện trải nghiệm người dùng, xử lý thanh toán, gửi thông báo về các hoạt động khuyến mại và chăm sóc khách hàng.</p>' +
            '<p><strong>Phạm vi thu thập thông tin:</strong> Các thông tin cá nhân mà chúng tôi thu thập bao gồm: họ tên, địa chỉ email, số điện thoại, thông tin thanh toán và các thông tin liên quan khác mà bạn cung cấp khi đăng ký tài khoản hoặc sử dụng dịch vụ.</p>' +

            '<h4>2. Phạm vi sử dụng thông tin</h4>' +
            '<p>Thông tin cá nhân của bạn sẽ được sử dụng cho các mục đích sau:</p>' +
            '<ul>' +
            '<li>Xử lý đơn đặt vé và thanh toán.</li>' +
            '<li>Gửi thông báo về các hoạt động khuyến mại, ưu đãi.</li>' +
            '<li>Cải thiện dịch vụ và trải nghiệm người dùng.</li>' +
            '<li>Liên hệ với bạn trong trường hợp có sự thay đổi về dịch vụ hoặc chính sách.</li>' +
            '<li>Đảm bảo tuân thủ các quy định pháp luật.</li>' +
            '</ul>' +

            '<h4>3. Thời gian lưu trữ thông tin</h4>' +
            '<p>Thông tin cá nhân của bạn sẽ được lưu trữ trong suốt quá trình bạn sử dụng dịch vụ của chúng tôi và sẽ được bảo mật tuyệt đối. Trong trường hợp bạn ngừng sử dụng dịch vụ, thông tin cá nhân của bạn sẽ được lưu trữ trong thời gian tối đa là 12 tháng, sau đó sẽ được xóa hoặc ẩn danh hóa.</p>' +


            '<h4>4. Những người hoặc tổ chức có thể được chia sẻ thông tin</h4>' +
            '<p>Thông tin cá nhân của bạn có thể được chia sẻ với các bên thứ ba trong các trường hợp sau:</p>' +
            '<ul>' +
            '<li>Đối tác cung cấp dịch vụ thanh toán để xử lý giao dịch.</li>' +
            '<li>Đối tác vận chuyển vé (nếu có).</li>' +
            '<li>Các cơ quan nhà nước có thẩm quyền khi có yêu cầu.</li>' +
            '<li>Các nhà cung cấp dịch vụ hỗ trợ cho hoạt động của chúng tôi như dịch vụ lưu trữ dữ liệu, dịch vụ bảo mật.</li>' +
            '</ul>' +

            '<h4>5. Quyền của người sử dụng thông tin cá nhân</h4>' +
            '<p>Bạn có quyền yêu cầu truy cập, chỉnh sửa, xóa hoặc hủy bỏ thông tin cá nhân của mình mà chúng tôi đang lưu trữ.</p>' +
            '<p>Bạn có quyền từ chối nhận các thông báo tiếp thị từ chúng tôi bất cứ lúc nào bằng cách nhấn vào liên kết "hủy đăng ký" trong email hoặc liên hệ trực tiếp với chúng tôi.</p>' +

            '<h4>6. Cam kết bảo mật thông tin cá nhân</h4>' +
            '<p>Chúng tôi cam kết bảo mật thông tin cá nhân của bạn bằng mọi biện pháp bảo mật nghiêm ngặt nhất.</p>' +
            '<p>Thông tin cá nhân của bạn sẽ không bị tiết lộ, bán hoặc cho thuê cho bất kỳ bên thứ ba nào mà không có sự đồng ý của bạn, ngoại trừ các trường hợp được nêu trong chính sách này.</p>' +
            '<p>Chúng tôi sử dụng các biện pháp bảo mật tiên tiến để bảo vệ thông tin cá nhân của bạn khỏi mất mát, lạm dụng hoặc thay đổi trái phép.</p>' +

            '<h4>7. Thay đổi chính sách bảo mật</h4>' +
            '<p>Chúng tôi có thể cập nhật chính sách bảo mật này theo thời gian. Mọi thay đổi sẽ được thông báo trên trang web của chúng tôi và có hiệu lực ngay khi được đăng tải.</p>' +
            '<p>Khuyến khích bạn thường xuyên kiểm tra chính sách bảo mật để đảm bảo bạn hiểu rõ các quyền lợi và nghĩa vụ của mình liên quan đến việc bảo mật thông tin cá nhân.</p>' +

            '<h4>8. Liên hệ</h4>' +
            '<p>Nếu bạn có bất kỳ câu hỏi hoặc yêu cầu nào liên quan đến chính sách bảo mật này, vui lòng liên hệ với bộ phận chăm sóc khách hàng của chúng tôi qua thông tin liên hệ được cung cấp trên trang web.</p>';
    } else if (tag === 'cau-hoi') {
        content.innerHTML =
            '<h3>Các câu hỏi thường gặp (FAQ)</h3>' +

            '<h4>1. Làm thế nào để đặt vé xem phim trực tuyến?</h4>' +
            '<p>Bạn có thể đặt vé xem phim trực tuyến bằng cách truy cập vào trang web của chúng tôi, chọn phim, ' +
            'suất chiếu, số lượng vé và thực hiện thanh toán theo hướng dẫn.</p>' +

            '<h4>2. Tôi có thể thanh toán bằng những phương thức nào?</h4>' +
            '<p>Chúng tôi chấp nhận thanh toán trực tuyến bằng thẻ tín dụng, thẻ ghi nợ (Visa, MasterCard, JCB), ' +
            'ví điện tử (Momo, ZaloPay, VNPay), và các cổng thanh toán trực tuyến khác.</p>' +

            '<h4>3. Làm thế nào để nhận vé sau khi đã đặt và thanh toán thành công?</h4>' +
            '<p>Sau khi thanh toán thành công, bạn sẽ nhận được một email xác nhận đặt vé kèm mã vé điện tử. ' +
            'Bạn có thể in vé hoặc lưu mã vé trên điện thoại để xuất trình tại rạp.</p>' +

            '<h4>4. Tôi có thể hủy vé đã đặt không?</h4>' +
            '<p>Vé đã mua thường không thể hủy hoặc hoàn tiền. Tuy nhiên, một số trường hợp đặc biệt có thể được xem xét. ' +
            'Vui lòng liên hệ với bộ phận chăm sóc khách hàng của chúng tôi để biết thêm chi tiết.</p>' +

            '<h4>5. Tôi có thể đổi vé đã mua sang suất chiếu khác không?</h4>' +
            '<p>Việc đổi vé phụ thuộc vào chính sách của rạp chiếu phim. ' +
            'Vui lòng liên hệ với bộ phận chăm sóc khách hàng của chúng tôi để được hỗ trợ.</p>' +

            '<h4>6. Làm thế nào để kiểm tra thông tin về suất chiếu và giá vé?</h4>' +
            '<p>Thông tin về suất chiếu và giá vé được cập nhật liên tục trên trang web của chúng tôi. ' +
            'Bạn có thể truy cập và tìm kiếm thông tin dễ dàng.</p>' +

            '<h4>7. Tôi có thể mua vé cho người khác không?</h4>' +
            '<p>Bạn có thể mua vé cho người khác bằng cách nhập thông tin người nhận khi đặt vé. ' +
            'Vé sẽ được gửi đến email của bạn và bạn có thể chuyển cho người nhận.</p>' +

            '<h4>8. Thông tin cá nhân của tôi có được bảo mật không?</h4>' +
            '<p>Chúng tôi cam kết bảo mật mọi thông tin cá nhân của bạn và chỉ sử dụng cho mục đích cung ' +
            'cấp dịch vụ và chăm sóc khách hàng. Chi tiết về cam kết bảo mật, vui lòng tham khảo chính sách bảo mật của chúng tôi.</p>' +

            '<h4>9. Tôi có thể liên hệ với ai nếu có vấn đề về đặt vé?</h4>' +
            '<p>Nếu bạn gặp bất kỳ vấn đề nào liên quan đến việc đặt vé, ' +
            'vui lòng liên hệ với bộ phận chăm sóc khách hàng của chúng tôi qua thông tin liên hệ được cung cấp trên trang web.</p>' +

            '<h4>10. Có được mang vào Desi không?</h4>' +
            '<p>Không, vui lòng không mang thức uống và đồ ăn từ bên ngoài vào rạp chiếu phim để duy trì môi trường sạch sẽ và an toàn cho tất cả khách hàng.</p>' +

            '<h4>11. Suất Chiếu Đặc Biệt là gì?</h4>' +
            '<p>Suất Chiếu Đặc Biệt là những suất chiếu được ra rạp trước ngày công chiếu chính thức. ' +
            'Đây thường là cơ hội để khán giả thưởng thức phim trước khi nó được công chiếu rộng rãi.</p>' +

            '<h4>12. Làm thế nào để đăng kí thẻ thành viên Desi?</h4>' +
            '<p>Để đăng kí tham gia vào DESI Movie Club, khách hàng có thể truy cập vào website www.dcine.vn hoặc đến đăng kí trực tiếp tại các rạp Desi.</p>' +

            '<h4>13. Thành viên của Desi Movie Club nhận được những ưu đãi gì?</h4>' +
            '<p>Khi tham gia vào DESI Movie Club, thành viên sẽ nhận được các ưu đãi đặc biệt như: Quà tặng sinh nhật, ' +
            'tích luỹ điểm thưởng và sử dụng điểm thưởng để quy đổi vé/bắp nước, cũng như các ưu đãi và chương trình khuyến mãi độc quyền khác.</p>';

    }
}

function initMap() {
    var mapDiv = document.getElementById('map');
    if (mapDiv) {
        mapDiv.innerHTML = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.0252841529773!2d109.22431467493323!3d13.777348786617194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x316f6c8459da74f1%3A0x433f43d4e1f75708!2zMzEyIFBoYW4gQuG7mWkgQ2jDonUsIFRy4bqnbiBIxrBuZyDEkOG6oW8sIFRow6BuaCBwaOG7kSBRdWkgTmjGoW4sIELDrG5oIMSQ4buLbmgsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1715913289655!5m2!1svi!2s" width="900" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }
}

function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
};